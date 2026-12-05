<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $userId = (int) auth()->id();

        $myReports = collect($this->dummyReports())
            ->where('user_id', $userId)
            ->values();

        $stats = [
            'total' => $myReports->count(),
            'in_progress' => $myReports->whereIn('status', ['Mencari', 'Diamankan'])->count(),
            'completed' => $myReports->where('status', 'Selesai')->count(),
        ];

        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));
        $status = trim((string) $request->query('status', ''));

        $reports = $myReports
            ->when($search !== '', fn ($col) => $col->filter(
                fn (array $row) => str_contains(mb_strtolower($row['name']), mb_strtolower($search))
                    || str_contains(mb_strtolower($row['report_code']), mb_strtolower($search))
                    || str_contains(mb_strtolower($row['location']), mb_strtolower($search))
            ))
            ->when($category !== '', fn ($col) => $col->where('category', $category))
            ->when($status !== '', fn ($col) => $col->where('status', $status))
            ->values();

        return view('student.reports.index', [
            'reports' => $reports,
            'stats' => $stats,
            'categories' => $myReports->pluck('category')->unique()->values(),
            'statuses' => $myReports->pluck('status')->unique()->values(),
            'filters' => [
                'q' => $search,
                'category' => $category,
                'status' => $status,
            ],
        ]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function dummyReports(): array
    {
        $currentUserId = (int) (auth()->id() ?? 1);

        return [
            [
                'id' => 1,
                'user_id' => $currentUserId,
                'report_code' => '#BRG-2406',
                'name' => 'Jam Tangan Analog',
                'category' => 'Aksesori',
                'type' => 'hilang',
                'type_label' => 'Hilang',
                'location' => 'Perpustakaan Lt. 2',
                'date' => '12 Jun 2024',
                'status' => 'Mencari',
                'status_bg' => 'bg-[#edf8c6] text-[#4d6f1f]',
                'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=200&q=80',
            ],
            [
                'id' => 3,
                'user_id' => $currentUserId,
                'report_code' => '#BRG-2405',
                'name' => 'iPhone 12 Hitam',
                'category' => 'Elektronik',
                'type' => 'ditemukan',
                'type_label' => 'Ditemukan',
                'location' => 'Gedung FIK Lt. 3',
                'date' => '11 Jun 2024',
                'status' => 'Diamankan',
                'status_bg' => 'bg-[#edf8c6] text-[#4d6f1f]',
                'image' => 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?auto=format&fit=crop&w=200&q=80',
            ],
            [
                'id' => 2,
                'user_id' => $currentUserId,
                'report_code' => '#BRG-2404',
                'name' => 'Dompet Kulit Hitam',
                'category' => 'Aksesori',
                'type' => 'hilang',
                'type_label' => 'Hilang',
                'location' => 'Kantin Bhineka',
                'date' => '10 Jun 2024',
                'status' => 'Selesai',
                'status_bg' => 'bg-[#edf8c6] text-[#4d6f1f]',
                'image' => 'https://images.unsplash.com/photo-1627123424574-724758594e93?auto=format&fit=crop&w=200&q=80',
            ],
        ];
    }
}
