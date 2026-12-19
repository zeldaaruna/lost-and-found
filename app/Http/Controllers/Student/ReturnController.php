<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Laporan;
use App\Models\Pengembalian;
use App\Notifications\PengembalianMasukNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ReturnController extends Controller
{
    public function myReturns(Request $request): View
    {
        $myReturns = Pengembalian::with('laporan.barang')
            ->where('user_id', (int) auth()->id())
            ->latest('return_date')
            ->get()
            ->map(function (Pengembalian $item): array {
                $barang = $item->laporan->barang;

                return [
                    'id' => $item->id,
                    'return_code' => $item->return_code,
                    'name' => $barang->item_name,
                    'category' => $barang->category,
                    'return_date' => $item->return_date->format('d M Y'),
                    'status' => $item->return_status,
                    'status_bg' => $item->return_status === 'Ditolak'
                        ? 'bg-red-100 text-red-700'
                        : 'bg-[#edf8c6] text-[#4d6f1f]',
                    'verification_notes' => $item->verification_notes ?? '-',
                    'image' => $barang->photo ?? 'https://via.placeholder.com/200?text=No+Image',
                ];
            });

        $stats = [
            'total' => $myReturns->count(),
            'in_progress' => $myReturns->where('status', 'Menunggu verifikasi')->count(),
            'completed' => $myReturns->whereIn('status', ['Disetujui', 'Ditolak'])->count(),
        ];

        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));
        $status = trim((string) $request->query('status', ''));

        $returns = $myReturns
            ->when($search !== '', fn ($col) => $col->filter(
                fn (array $row) => str_contains(mb_strtolower($row['name']), mb_strtolower($search))
                    || str_contains(mb_strtolower($row['return_code']), mb_strtolower($search))
                    || str_contains(mb_strtolower($row['verification_notes']), mb_strtolower($search))
            ))
            ->when($category !== '', fn ($col) => $col->where('category', $category))
            ->when($status !== '', fn ($col) => $col->where('status', $status))
            ->values();

        $categories = $myReturns->pluck('category')->unique()
            ->sortBy(fn (string $cat) => in_array(mb_strtolower($cat), ['lainnya', 'lain-lain'], true) ? 1 : 0)
            ->values();

        return view('student.returns.index', [
            'returns' => $returns,
            'stats' => $stats,
            'categories' => $categories,
            'statuses' => $myReturns->pluck('status')->unique()->values(),
            'filters' => [
                'q' => $search,
                'category' => $category,
                'status' => $status,
            ],
        ]);
    }

    public function notifications(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($request->boolean('mark_read')) {
            $user->unreadNotifications->markAsRead();
        }

        return response()->json([
            'unread_count' => $user->unreadNotifications()->count(),
            'notifications' => $user->notifications()->latest()->get(),
        ]);
    }

    public function create(int $id): View
    {
        $barang = Barang::with('laporans')->where('item_type', 'hilang')->findOrFail($id);
        $laporan = $barang->laporans->first();

        abort_if(! $laporan, 404);
        abort_if((int) $laporan->user_id === (int) auth()->id(), 403, 'Pemilik laporan tidak dapat mengajukan pengembalian untuk laporannya sendiri.');
        abort_if($laporan->report_status === 'Selesai' || $barang->item_status === 'Selesai', 403, 'Barang sudah selesai diproses. Pengajuan pengembalian tidak tersedia.');

        return view('student.returns.create', [
            'barang' => $barang,
            'laporan' => $laporan,
            'submitDate' => now(),
        ]);
    }

    public function store(Request $request, int $id): RedirectResponse
    {
        $barang = Barang::with('laporans.user')->where('item_type', 'hilang')->findOrFail($id);
        $laporan = $barang->laporans->first();

        abort_if(! $laporan, 404);
        abort_if((int) $laporan->user_id === (int) auth()->id(), 403, 'Pemilik laporan tidak dapat mengajukan pengembalian untuk laporannya sendiri.');
        abort_if($laporan->report_status === 'Selesai' || $barang->item_status === 'Selesai', 403, 'Barang sudah selesai diproses. Pengajuan pengembalian tidak tersedia.');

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

        $photoPath = Storage::disk('public')->putFile('returns', $request->file('ownership_proof'));
        $nextNumber = str_pad((string) ((Pengembalian::max('id') ?? 0) + 1), 3, '0', STR_PAD_LEFT);

        $pengembalian = Pengembalian::create([
            'return_code' => 'PGM-' . now()->format('Y') . '-' . $nextNumber,
            'user_id' => auth()->id(),
            'laporan_id' => $laporan->id,
            'return_date' => now(),
            'contact_information' => auth()->user()?->email,
            'found_photo' => '/storage/' . $photoPath,
            'additional_notes' => $validated['additional_notes'],
            'return_status' => 'Menunggu verifikasi',
        ]);

        return redirect()
            ->route('student.returns.index')
            ->with('status_message', 'Pengajuan pengembalian barang berhasil dikirim.');
    }

    public function incoming(int $laporanId): View
    {
        $laporan = Laporan::with(['barang', 'pengembalians' => fn ($q) => $q->with('user')->latest('return_date')])
            ->findOrFail($laporanId);

        abort_if((int) $laporan->user_id !== (int) auth()->id(), 403, 'Anda tidak memiliki akses ke pengajuan laporan ini.');

        return view('student.returns.incoming', [
            'laporan' => $laporan,
            'pengembalians' => $laporan->pengembalians,
        ]);
    }

    public function show(int $id): View
    {
        $pengembalian = Pengembalian::with(['user:id,name,email', 'laporan.barang'])
            ->findOrFail($id);

        $userId = (int) auth()->id();
        $isOwner = (int) $pengembalian->laporan->user_id === $userId;
        $isFinder = (int) $pengembalian->user_id === $userId;

        abort_if(! $isOwner && ! $isFinder, 403, 'Anda tidak memiliki akses ke pengajuan pengembalian ini.');

        return view('student.returns.show', [
            'pengembalian' => $pengembalian,
            'isOwner' => $isOwner,
            'canDecide' => $isOwner && ! $isFinder && $pengembalian->return_status === 'Menunggu verifikasi',
        ]);
    }

    public function decide(Request $request, int $id): RedirectResponse
    {
        $pengembalian = Pengembalian::with('laporan.barang')->findOrFail($id);
        $laporan = $pengembalian->laporan;
        $userId = (int) auth()->id();

        abort_if((int) $laporan->user_id !== $userId, 403, 'Hanya pemilik laporan yang dapat menyetujui atau menolak pengajuan ini.');
        abort_if((int) $pengembalian->user_id === $userId, 403, 'Pemilik tidak boleh menyetujui pengajuan miliknya sendiri.');

        $validated = $request->validate([
            'decision' => ['required', 'in:approve,reject'],
            'verification_notes' => ['required_if:decision,reject', 'nullable', 'string', 'max:500'],
        ], [
            'verification_notes.required_if' => 'Catatan atau alasan penolakan wajib diisi jika pengajuan ditolak.',
        ]);

        $error = null;

        DB::transaction(function () use ($pengembalian, $laporan, $validated, $userId, &$error): void {
            $lockedLaporan = Laporan::where('id', $laporan->id)->lockForUpdate()->firstOrFail();
            $lockedPengembalian = Pengembalian::where('id', $pengembalian->id)->lockForUpdate()->firstOrFail();

            if ($lockedPengembalian->return_status !== 'Menunggu verifikasi') {
                $error = 'Pengajuan pengembalian ini sudah diproses sebelumnya.';

                return;
            }

            if ($validated['decision'] === 'approve') {
                $alreadyApproved = Pengembalian::where('laporan_id', $lockedLaporan->id)
                    ->where('return_status', 'Disetujui')
                    ->exists();

                if ($alreadyApproved) {
                    $error = 'Laporan ini sudah memiliki pengajuan pengembalian yang disetujui.';

                    return;
                }

                $lockedPengembalian->update([
                    'return_status' => 'Disetujui',
                    'verified_by' => $userId,
                    'verification_date' => now(),
                    'verification_notes' => trim((string) ($validated['verification_notes'] ?? '')) ?: 'Pengembalian disetujui oleh pemilik barang.',
                ]);

                $lockedLaporan->update(['report_status' => 'Selesai']);
                $lockedLaporan->barang?->update(['item_status' => 'Selesai']);

                return;
            }

            $lockedPengembalian->update([
                'return_status' => 'Ditolak',
                'verified_by' => $userId,
                'verification_date' => now(),
                'verification_notes' => trim((string) $validated['verification_notes']),
            ]);
        });

        if ($error !== null) {
            return back()->withErrors(['decision' => $error]);
        }

        $label = $validated['decision'] === 'approve' ? 'Disetujui' : 'Ditolak';

        return back()->with('status_message', "Pengajuan pengembalian {$pengembalian->return_code} berhasil {$label}.");
    }
}
