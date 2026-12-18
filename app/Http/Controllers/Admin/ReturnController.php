<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReturnController extends Controller
{
    public function index(Request $request): View
    {
        $allReturns = Pengembalian::with(['user', 'laporan.barang'])
            ->latest('return_date')
            ->get()
            ->map(fn (Pengembalian $item) => $this->mapPengembalian($item));

        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $returns = $allReturns
            ->when($search !== '', fn ($col) => $col->filter(
                fn (array $row) => str_contains(mb_strtolower($row['item_name']), mb_strtolower($search))
                    || str_contains(mb_strtolower($row['return_code']), mb_strtolower($search))
                    || str_contains(mb_strtolower($row['finder_name']), mb_strtolower($search))
                    || str_contains(mb_strtolower($row['report_code']), mb_strtolower($search))
            ))
            ->when($status !== '', fn ($col) => $col->where('status', $status))
            ->values();

        return view('admin.returns.index', [
            'returns' => $returns,
            'statuses' => ['Menunggu verifikasi', 'Disetujui', 'Ditolak'],
            'filters' => [
                'q' => $search,
                'status' => $status,
            ],
        ]);
    }

    public function show(int $id): View
    {
        $pengembalian = Pengembalian::with(['user', 'laporan.barang', 'verifier'])->findOrFail($id);

        return view('admin.returns.show', [
            'item' => $this->mapPengembalian($pengembalian),
        ]);
    }

    public function verify(Request $request, int $id): RedirectResponse
    {
        $pengembalian = Pengembalian::findOrFail($id);

        if ($pengembalian->return_status !== 'Menunggu verifikasi') {
            return redirect()
                ->route('admin.returns.show', $pengembalian->id)
                ->withErrors(['decision' => 'Pengajuan pengembalian ini sudah diproses dan tidak dapat diubah kembali.']);
        }

        $validated = $request->validate([
            'decision' => ['required', 'in:approve,reject'],
            'verification_notes' => ['required_if:decision,reject', 'nullable', 'string', 'max:500'],
        ], [
            'verification_notes.required_if' => 'Catatan atau alasan penolakan wajib diisi jika pengajuan ditolak.',
        ]);

        $newStatus = $validated['decision'] === 'approve' ? 'Disetujui' : 'Ditolak';
        $notes = trim((string) ($validated['verification_notes'] ?? ''));

        $pengembalian->update([
            'return_status' => $newStatus,
            'verified_by' => auth()->id(),
            'verification_date' => now(),
            'verification_notes' => $notes !== ''
                ? $notes
                : ($newStatus === 'Disetujui' ? 'Pengembalian barang sesuai dan disetujui admin.' : 'Ditolak oleh admin.'),
        ]);

        return redirect()
            ->route('admin.returns.show', $pengembalian->id)
            ->with('status_message', "Pengajuan pengembalian {$pengembalian->return_code} berhasil diperbarui menjadi {$newStatus}.");
    }

    /**
     * @return array<string, mixed>
     */
    private function mapPengembalian(Pengembalian $pengembalian): array
    {
        $laporan = $pengembalian->laporan;
        $barang = $laporan->barang;
        $user = $pengembalian->user;

        return [
            'id' => $pengembalian->id,
            'return_code' => $pengembalian->return_code,
            'report_code' => $laporan->report_code,
            'item_name' => $barang->item_name,
            'category' => $barang->category,
            'location' => $barang->detail_location ?? $barang->location,
            'report_date' => $laporan->report_date->format('d M Y'),
            'return_date' => $pengembalian->return_date->format('d M Y'),
            'item_description' => $barang->description,
            'item_image' => $barang->photo ?? 'https://via.placeholder.com/400?text=No+Image',
            'found_photo' => $pengembalian->found_photo,
            'finder_name' => $user->name,
            'finder_contact' => $pengembalian->contact_information ?? $user->email,
            'additional_notes' => $pengembalian->additional_notes,
            'status' => $pengembalian->return_status,
            'status_bg' => $pengembalian->return_status === 'Ditolak'
                ? 'bg-red-100 text-red-700'
                : 'bg-[#edf8c6] text-[#4d6f1f]',
            'is_processed' => $pengembalian->return_status !== 'Menunggu verifikasi',
            'verification_notes' => $pengembalian->verification_notes,
            'verified_by_name' => $pengembalian->verifier?->name,
            'verification_date' => $pengembalian->verification_date?->format('d M Y H:i'),
        ];
    }
}
