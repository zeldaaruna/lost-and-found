<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Klaim;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ClaimController extends Controller
{
    public function index(Request $request): View
    {
        $userId = (int) auth()->id();

        $myClaims = Klaim::with('laporan.barang')
            ->where('user_id', $userId)
            ->whereHas('laporan', fn ($q) => $q->where('report_type', 'ditemukan'))
            ->latest('claim_date')
            ->get()
            ->map(function (Klaim $klaim): array {
                $laporan = $klaim->laporan;
                $barang = $laporan->barang;

                $displayStatus = match ($klaim->claim_status) {
                    'Menunggu verifikasi' => 'Menunggu Verifikasi',
                    'Disetujui' => $laporan->report_status === 'Menunggu Pengambilan'
                        ? 'Menunggu Pengambilan'
                        : ($laporan->report_status === 'Selesai' ? 'Selesai' : 'Disetujui'),
                    default => $klaim->claim_status,
                };

                return [
                    'id' => $klaim->id,
                    'claim_code' => $klaim->claim_code,
                    'item_id' => $barang->id,
                    'item_type' => $barang->item_type,
                    'name' => $barang->item_name,
                    'category' => $barang->category,
                    'claim_date' => $klaim->claim_date->format('d M Y'),
                    'raw_status' => $klaim->claim_status,
                    'status' => $displayStatus,
                    'status_bg' => $klaim->claim_status === 'Ditolak'
                        ? 'bg-red-100 text-red-700'
                        : 'bg-[#edf8c6] text-[#4d6f1f]',
                    'verification_notes' => $klaim->verification_notes ?? '-',
                    'image' => $barang->photo ?? 'https://via.placeholder.com/200?text=No+Image',
                ];
            });

        $stats = [
            'total' => $myClaims->count(),
            'in_progress' => $myClaims->where('raw_status', 'Menunggu verifikasi')->count(),
            'completed' => $myClaims->whereIn('raw_status', ['Disetujui', 'Ditolak'])->count(),
        ];

        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));
        $status = trim((string) $request->query('status', ''));

        $claims = $myClaims
            ->when($search !== '', fn ($col) => $col->filter(
                fn (array $row) => str_contains(mb_strtolower($row['name']), mb_strtolower($search))
                    || str_contains(mb_strtolower($row['claim_code']), mb_strtolower($search))
                    || str_contains(mb_strtolower($row['verification_notes']), mb_strtolower($search))
            ))
            ->when($category !== '', fn ($col) => $col->where('category', $category))
            ->when($status !== '', fn ($col) => $col->where('status', $status))
            ->values();

        $categories = $myClaims->pluck('category')->unique()
            ->sortBy(fn (string $cat) => in_array(mb_strtolower($cat), ['lainnya', 'lain-lain'], true) ? 1 : 0)
            ->values();

        return view('student.claims.index', [
            'claims' => $claims,
            'stats' => $stats,
            'categories' => $categories,
            'statuses' => $myClaims->pluck('status')->unique()->values(),
            'filters' => [
                'q' => $search,
                'category' => $category,
                'status' => $status,
            ],
        ]);
    }

    public function show(int $id): View
    {
        $klaim = Klaim::with(['user:id,name,email', 'laporan.barang'])->findOrFail($id);

        abort_if((int) $klaim->user_id !== (int) auth()->id(), 403, 'Anda tidak memiliki akses ke pengajuan klaim ini.');

        return view('student.claims.show', [
            'klaim' => $klaim,
        ]);
    }

    public function create(int $id): View|RedirectResponse
    {
        $barang = Barang::with('laporans.klaims')->where('item_type', 'ditemukan')->findOrFail($id);
        $laporan = $barang->laporans->first();

        abort_if(! $laporan, 404);
        abort_if((int) $laporan->user_id === (int) auth()->id(), 403, 'Pelapor tidak dapat mengajukan klaim untuk barang yang dilaporkannya sendiri.');

        if ($activeStatus = $this->activeClaimStatus($barang)) {
            return redirect()
                ->route('student.items.show', ['type' => 'ditemukan', 'id' => $barang->id])
                ->withErrors(['claim' => $activeStatus === 'Disetujui'
                    ? 'Barang ini sudah diklaim.'
                    : 'Barang ini sedang dalam proses klaim.']);
        }

        return view('student.claims.create', [
            'barang' => $barang,
            'laporan' => $laporan,
            'claimDate' => now(),
        ]);
    }

    public function store(Request $request, int $id): RedirectResponse
    {
        $barang = Barang::with('laporans.klaims')->where('item_type', 'ditemukan')->findOrFail($id);
        $laporan = $barang->laporans->first();

        abort_if(! $laporan, 404);
        abort_if((int) $laporan->user_id === (int) auth()->id(), 403, 'Pelapor tidak dapat mengajukan klaim untuk barang yang dilaporkannya sendiri.');

        if ($activeStatus = $this->activeClaimStatus($barang)) {
            return redirect()
                ->route('student.items.show', ['type' => 'ditemukan', 'id' => $barang->id])
                ->withErrors(['claim' => $activeStatus === 'Disetujui'
                    ? 'Barang ini sudah diklaim.'
                    : 'Barang ini sedang dalam proses klaim.']);
        }

        $validated = $request->validate([
            'ownership_proof' => ['required_without:ownership_proof_files', 'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'ownership_proof_files' => ['required_without:ownership_proof', 'nullable', 'array', 'min:1'],
            'ownership_proof_files.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'additional_notes' => ['required', 'string', 'max:2000'],
        ], [
            'ownership_proof.required_without' => 'Bukti kepemilikan wajib diunggah.',
            'ownership_proof_files.required_without' => 'Bukti kepemilikan wajib diunggah.',
            'ownership_proof.mimes' => 'Format bukti kepemilikan harus JPG, PNG, atau PDF.',
            'ownership_proof_files.*.mimes' => 'Format bukti kepemilikan harus JPG, PNG, atau PDF.',
            'ownership_proof.max' => 'Ukuran file bukti kepemilikan maksimal 5 MB.',
            'ownership_proof_files.*.max' => 'Ukuran file bukti kepemilikan maksimal 5 MB.',
            'additional_notes.required' => 'Keterangan kepemilikan wajib diisi.',
        ]);

        $uploadedFiles = [];
        if ($request->hasFile('ownership_proof_files')) {
            $uploadedFiles = $request->file('ownership_proof_files');
        } elseif ($request->hasFile('ownership_proof')) {
            $uploadedFiles = [$request->file('ownership_proof')];
        }

        $storedPaths = [];
        foreach ($uploadedFiles as $file) {
            $storedPaths[] = '/storage/' . Storage::disk('public')->putFile('claims', $file);
        }

        $nextNumber = str_pad((string) ((Klaim::max('id') ?? 0) + 1), 3, '0', STR_PAD_LEFT);

        Klaim::create([
            'claim_code' => 'KLM-' . now()->format('Y') . '-' . $nextNumber,
            'user_id' => auth()->id(),
            'laporan_id' => $laporan->id,
            'claim_date' => now(),
            'claimant_relation' => 'Pemilik langsung',
            'contact_information' => auth()->user()?->email,
            'ownership_proof' => count($storedPaths) . ' lampiran bukti kepemilikan',
            'ownership_proof_files' => $storedPaths,
            'additional_notes' => $validated['additional_notes'],
            'claim_status' => 'Menunggu verifikasi',
        ]);

        return redirect()
            ->route('student.claims.index')
            ->with('status_message', 'Klaim barang berhasil dikirim dan sedang menunggu verifikasi admin.');
    }

    private function activeClaimStatus(Barang $barang): ?string
    {
        if (in_array($barang->item_status, ['Selesai', 'Menunggu Pengambilan'], true)) {
            return 'Disetujui';
        }

        $statuses = $barang->laporans
            ->flatMap(fn ($laporan) => $laporan->klaims)
            ->pluck('claim_status');

        if ($statuses->contains('Disetujui')) {
            return 'Disetujui';
        }

        if ($statuses->contains('Menunggu verifikasi')) {
            return 'Menunggu verifikasi';
        }

        return null;
    }
}
