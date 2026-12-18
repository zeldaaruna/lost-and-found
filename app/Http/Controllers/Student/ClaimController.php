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
            ->latest('claim_date')
            ->get()
            ->map(function (Klaim $klaim): array {
                $barang = $klaim->laporan->barang;

                return [
                    'id' => $klaim->id,
                    'claim_code' => $klaim->claim_code,
                    'item_id' => $barang->id,
                    'item_type' => $barang->item_type,
                    'name' => $barang->item_name,
                    'claim_date' => $klaim->claim_date->format('d M Y'),
                    'status' => $klaim->claim_status,
                    'status_bg' => $klaim->claim_status === 'Ditolak'
                        ? 'bg-red-100 text-red-700'
                        : 'bg-[#edf8c6] text-[#4d6f1f]',
                    'verification_notes' => $klaim->verification_notes ?? '—',
                    'image' => $barang->photo ?? 'https://via.placeholder.com/200?text=No+Image',
                ];
            });

        $stats = [
            'total' => $myClaims->count(),
            'in_progress' => $myClaims->where('status', 'Menunggu verifikasi')->count(),
            'completed' => $myClaims->whereIn('status', ['Disetujui', 'Ditolak'])->count(),
        ];

        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $claims = $myClaims
            ->when($search !== '', fn ($col) => $col->filter(
                fn (array $row) => str_contains(mb_strtolower($row['name']), mb_strtolower($search))
                    || str_contains(mb_strtolower($row['claim_code']), mb_strtolower($search))
                    || str_contains(mb_strtolower($row['verification_notes']), mb_strtolower($search))
            ))
            ->when($status !== '', fn ($col) => $col->where('status', $status))
            ->values();

        return view('student.claims.index', [
            'claims' => $claims,
            'stats' => $stats,
            'statuses' => $myClaims->pluck('status')->unique()->values(),
            'filters' => [
                'q' => $search,
                'status' => $status,
            ],
        ]);
    }

    public function create(int $id): View|RedirectResponse
    {
        $barang = Barang::with('laporans.klaims')->where('item_type', 'ditemukan')->findOrFail($id);
        $laporan = $barang->laporans->first();

        abort_if(! $laporan, 404);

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

        if ($activeStatus = $this->activeClaimStatus($barang)) {
            return redirect()
                ->route('student.items.show', ['type' => 'ditemukan', 'id' => $barang->id])
                ->withErrors(['claim' => $activeStatus === 'Disetujui'
                    ? 'Barang ini sudah diklaim.'
                    : 'Barang ini sedang dalam proses klaim.']);
        }

        $validated = $request->validate([
            'ownership_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'additional_notes' => ['required', 'string', 'max:2000'],
        ], [
            'ownership_proof.required' => 'Bukti kepemilikan wajib diunggah.',
            'ownership_proof.file' => 'Bukti kepemilikan harus berupa file yang valid.',
            'ownership_proof.mimes' => 'Format bukti kepemilikan harus JPG, PNG, atau PDF.',
            'ownership_proof.max' => 'Ukuran file bukti kepemilikan maksimal 5 MB.',
            'additional_notes.required' => 'Keterangan kepemilikan wajib diisi.',
        ]);

        $proofPath = Storage::disk('public')->putFile('claims', $request->file('ownership_proof'));
        $nextNumber = str_pad((string) ((Klaim::max('id') ?? 0) + 1), 3, '0', STR_PAD_LEFT);

        Klaim::create([
            'claim_code' => 'KLM-' . now()->format('Y') . '-' . $nextNumber,
            'user_id' => auth()->id(),
            'laporan_id' => $laporan->id,
            'claim_date' => now(),
            'claimant_relation' => 'Pemilik langsung',
            'contact_information' => auth()->user()?->email,
            'ownership_proof' => '/storage/' . $proofPath,
            'additional_notes' => $validated['additional_notes'],
            'claim_status' => 'Menunggu verifikasi',
        ]);

        return redirect()
            ->route('student.claims.index')
            ->with('status_message', 'Klaim barang berhasil dikirim dan sedang menunggu verifikasi admin.');
    }

    public function createReturn(int $id): View
    {
        $barang = Barang::with('laporans')->where('item_type', 'hilang')->findOrFail($id);
        $laporan = $barang->laporans->first();

        abort_if(! $laporan, 404);

        return view('student.returns.create', [
            'barang' => $barang,
            'laporan' => $laporan,
            'submitDate' => now(),
        ]);
    }

    public function storeReturn(Request $request, int $id): RedirectResponse
    {
        $barang = Barang::with('laporans')->where('item_type', 'hilang')->findOrFail($id);
        $laporan = $barang->laporans->first();

        abort_if(! $laporan, 404);

        $validated = $request->validate([
            'ownership_proof' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'additional_notes' => ['required', 'string', 'max:2000'],
        ], [
            'ownership_proof.required' => 'Foto bukti barang wajib diunggah.',
            'ownership_proof.image' => 'Bukti barang harus berupa gambar.',
            'ownership_proof.mimes' => 'Format foto bukti barang harus JPG atau PNG.',
            'ownership_proof.max' => 'Ukuran foto bukti barang maksimal 5 MB.',
            'additional_notes.required' => 'Keterangan penemuan wajib diisi.',
        ]);

        $proofPath = Storage::disk('public')->putFile('returns', $request->file('ownership_proof'));
        $nextNumber = str_pad((string) ((Klaim::max('id') ?? 0) + 1), 3, '0', STR_PAD_LEFT);

        Klaim::create([
            'claim_code' => 'KLM-' . now()->format('Y') . '-' . $nextNumber,
            'user_id' => auth()->id(),
            'laporan_id' => $laporan->id,
            'claim_date' => now(),
            'claimant_relation' => 'Penemu barang',
            'contact_information' => auth()->user()?->email,
            'ownership_proof' => '/storage/' . $proofPath,
            'additional_notes' => $validated['additional_notes'],
            'claim_status' => 'Menunggu verifikasi',
        ]);

        return redirect()
            ->route('student.claims.index')
            ->with('status_message', 'Pengajuan pengembalian barang berhasil dikirim dan sedang menunggu verifikasi admin.');
    }

    private function activeClaimStatus(Barang $barang): ?string
    {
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
