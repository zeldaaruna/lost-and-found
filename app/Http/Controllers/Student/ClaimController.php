<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClaimController extends Controller
{
    public function index(Request $request): View
    {
        $userId = (int) auth()->id();

        $myClaims = collect($this->dummyClaims())
            ->where('user_id', $userId)
            ->values();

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

    /**
     * @return array<int, array<string, mixed>>
     */
    private function dummyClaims(): array
    {
        $currentUserId = (int) (auth()->id() ?? 1);

        return [
            [
                'id' => 1,
                'user_id' => $currentUserId,
                'claim_code' => 'KLM-2024-018',
                'item_id' => 3,
                'item_type' => 'ditemukan',
                'name' => 'Kacamata Bingkai Hitam',
                'claim_date' => '14 Jun 2024',
                'status' => 'Menunggu verifikasi',
                'status_bg' => 'bg-[#edf8c6] text-[#4d6f1f]',
                'verification_notes' => '—',
                'image' => 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=200&q=80',
            ],
            [
                'id' => 2,
                'user_id' => $currentUserId,
                'claim_code' => 'KLM-2024-019',
                'item_id' => 1,
                'item_type' => 'hilang',
                'name' => 'Jam Tangan Analog',
                'claim_date' => '13 Jun 2024',
                'status' => 'Disetujui',
                'status_bg' => 'bg-[#edf8c6] text-[#4d6f1f]',
                'verification_notes' => 'Bukti kepemilikan sesuai dengan deskripsi.',
                'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=200&q=80',
            ],
            [
                'id' => 3,
                'user_id' => $currentUserId,
                'claim_code' => 'KLM-2024-020',
                'item_id' => 3,
                'item_type' => 'ditemukan',
                'name' => 'iPhone 12 Hitam',
                'claim_date' => '12 Jun 2024',
                'status' => 'Ditolak',
                'status_bg' => 'bg-red-100 text-red-700',
                'verification_notes' => 'Bukti kepemilikan tidak cukup memadai.',
                'image' => 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?auto=format&fit=crop&w=200&q=80',
            ],
        ];
    }
}
