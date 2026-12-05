<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $allReports = collect($this->dummyReports());

        $stats = [
            'total' => $allReports->count(),
            'lost' => $allReports->where('type', 'hilang')->where('status', '!=', 'Selesai')->count(),
            'found' => $allReports->where('type', 'ditemukan')->count(),
            'pending_verification' => 2,
        ];

        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));
        $status = trim((string) $request->query('status', ''));

        $reports = $allReports
            ->when($search !== '', fn ($col) => $col->filter(
                fn (array $row) => str_contains(mb_strtolower($row['name']), mb_strtolower($search))
                    || str_contains(mb_strtolower($row['report_code']), mb_strtolower($search))
                    || str_contains(mb_strtolower($row['location']), mb_strtolower($search))
            ))
            ->when($category !== '', fn ($col) => $col->where('category', $category))
            ->when($status !== '', fn ($col) => $col->where('status', $status))
            ->values();

        return view('admin.dashboard', [
            'reports' => $reports,
            'stats' => $stats,
            'categories' => $allReports->pluck('category')->unique()->values(),
            'statuses' => $allReports->pluck('status')->unique()->values(),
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
        return [
            [
                'id' => 1,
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
