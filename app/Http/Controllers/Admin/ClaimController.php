<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Klaim;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ClaimController extends Controller
{
    public function index(Request $request): View
    {
        $allClaims = Klaim::with(['user', 'laporan.barang'])
            ->whereHas('laporan', fn ($q) => $q->where('report_type', 'ditemukan'))
            ->latest('claim_date')
            ->get()
            ->map(fn (Klaim $klaim) => $this->mapKlaim($klaim));

        $search = trim((string) $request->query('q', ''));
        $type = trim((string) $request->query('type', ''));
        $category = trim((string) $request->query('category', ''));
        $status = trim((string) $request->query('status', ''));

        $claims = $allClaims
            ->when($search !== '', fn ($col) => $col->filter(
                fn (array $row) => str_contains(mb_strtolower($row['item_name']), mb_strtolower($search))
                    || str_contains(mb_strtolower($row['claim_code']), mb_strtolower($search))
                    || str_contains(mb_strtolower($row['claimant_name']), mb_strtolower($search))
            ))
            ->when($type !== '', fn ($col) => $col->where('item_type', $type))
            ->when($category !== '', fn ($col) => $col->where('category', $category))
            ->when($status !== '', fn ($col) => $col->where('status', $status))
            ->values();

        $categories = $allClaims->pluck('category')->unique()
            ->sortBy(fn (string $cat) => in_array(mb_strtolower($cat), ['lainnya', 'lain-lain'], true) ? 1 : 0)
            ->values();

        return view('admin.claims.index', [
            'claims' => $claims,
            'categories' => $categories,
            'statuses' => $allClaims->pluck('status')->unique()->values(),
            'filters' => [
                'q' => $search,
                'type' => $type,
                'category' => $category,
                'status' => $status,
            ],
        ]);
    }

    public function show(int $id): View
    {
        $klaim = Klaim::with(['user', 'laporan.barang'])->findOrFail($id);

        return view('admin.claims.show', [
            'claim' => $this->mapKlaim($klaim),
        ]);
    }

    public function verify(Request $request, int $id): RedirectResponse
    {
        $klaim = Klaim::with('laporan.barang')->findOrFail($id);

        if ($klaim->claim_status !== 'Menunggu verifikasi') {
            return redirect()
                ->route('admin.claims.show', $klaim->id)
                ->withErrors(['decision' => 'Klaim ini sudah diputuskan dan tidak dapat diverifikasi ulang.']);
        }

        $validated = $request->validate([
            'decision' => ['required', 'in:approve,reject'],
            'verification_notes' => ['required_if:decision,reject', 'nullable', 'string', 'max:500'],
        ], [
            'verification_notes.required_if' => 'Catatan atau alasan penolakan wajib diisi jika klaim ditolak.',
        ]);

        $newStatus = $validated['decision'] === 'approve' ? 'Disetujui' : 'Ditolak';
        $notes = trim((string) ($validated['verification_notes'] ?? ''));

        DB::transaction(function () use ($klaim, $newStatus, $notes): void {
            $klaim->update([
                'claim_status' => $newStatus,
                'verified_by' => auth()->id(),
                'verification_date' => now(),
                'verification_notes' => $notes !== ''
                    ? $notes
                    : ($newStatus === 'Disetujui' ? 'Bukti kepemilikan sesuai dan disetujui admin.' : 'Ditolak oleh admin.'),
            ]);

            if ($newStatus === 'Disetujui') {
                $klaim->laporan?->update(['report_status' => 'Menunggu Pengambilan']);
                $klaim->laporan?->barang?->update(['item_status' => 'Menunggu Pengambilan']);
            }
        });

        return redirect()
            ->route('admin.claims.show', $klaim->id)
            ->with('status_message', "Klaim {$klaim->claim_code} berhasil diperbarui menjadi {$newStatus}.");
    }

    public function handover(int $id): RedirectResponse
    {
        $error = null;

        DB::transaction(function () use ($id, &$error): void {
            $klaim = Klaim::with('laporan.barang')->lockForUpdate()->findOrFail($id);

            if ($klaim->claim_status !== 'Disetujui') {
                $error = 'Penyerahan hanya dapat dikonfirmasi untuk klaim yang sudah disetujui.';

                return;
            }

            if (! $klaim->laporan || $klaim->laporan->report_status !== 'Menunggu Pengambilan') {
                $error = 'Penyerahan barang sudah dikonfirmasi atau status laporan tidak valid.';

                return;
            }

            $klaim->laporan->update(['report_status' => 'Selesai']);
            $klaim->laporan->barang?->update(['item_status' => 'Selesai']);
        });

        if ($error !== null) {
            return redirect()
                ->route('admin.claims.show', $id)
                ->withErrors(['handover' => $error]);
        }

        return redirect()
            ->route('admin.claims.show', $id)
            ->with('status_message', 'Penyerahan barang berhasil dikonfirmasi. Status laporan sekarang Selesai.');
    }

    /**
     * @return array<string, mixed>
     */
    private function mapKlaim(Klaim $klaim): array
    {
        $barang = $klaim->laporan->barang;
        $user = $klaim->user;

        return [
            'id' => $klaim->id,
            'claim_code' => $klaim->claim_code,
            'item_name' => $barang->item_name,
            'item_type' => $barang->item_type,
            'item_type_label' => $barang->item_type === 'hilang' ? 'Barang hilang' : 'Barang ditemukan',
            'category' => $barang->category,
            'location' => $barang->detail_location ?? $barang->location,
            'date' => $klaim->claim_date->format('d M Y'),
            'item_description' => $barang->description,
            'item_image' => $barang->photo ?? 'https://via.placeholder.com/400?text=No+Image',
            'claimant_name' => $user->name,
            'claimant_contact' => $user->email,
            'claimant_relation' => $klaim->claimant_relation,
            'evidence_summary' => $klaim->ownership_proof ?? '-',
            'evidence_files' => is_array($klaim->ownership_proof_files) ? $klaim->ownership_proof_files : [],
            'claim_description' => $klaim->additional_notes ?? '-',
            'status' => $klaim->claim_status,
            'report_status' => $klaim->laporan->report_status,
            'can_handover' => $klaim->claim_status === 'Disetujui' && $klaim->laporan->report_status === 'Menunggu Pengambilan',
            'is_processed' => $klaim->claim_status !== 'Menunggu verifikasi',
            'status_bg' => $klaim->claim_status === 'Ditolak'
                ? 'bg-red-100 text-red-700'
                : 'bg-[#edf8c6] text-[#4d6f1f]',
            'verification_notes' => $klaim->claim_status !== 'Menunggu verifikasi'
                ? $klaim->verification_notes
                : null,
        ];
    }
}
