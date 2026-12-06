<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Klaim;
use Illuminate\Http\Request;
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
}
