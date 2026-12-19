<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Klaim;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $allReports = Laporan::with('barang')
            ->latest('report_date')
            ->get()
            ->map(function (Laporan $laporan): array {
                $barang = $laporan->barang;

                return [
                    'id' => $barang->id,
                    'laporan_id' => $laporan->id,
                    'report_code' => $laporan->report_code,
                    'name' => $barang->item_name,
                    'category' => $barang->category,
                    'type' => $laporan->report_type,
                    'type_label' => $laporan->report_type === 'hilang' ? 'Hilang' : 'Ditemukan',
                    'location' => $barang->detail_location ?? $barang->location,
                    'date' => $laporan->report_date->format('d M Y'),
                    'status' => $laporan->report_status,
                    'status_bg' => 'bg-[#edf8c6] text-[#4d6f1f]',
                    'image' => $barang->photo ?? 'https://via.placeholder.com/200?text=No+Image',
                ];
            });

        $stats = [
            'total' => $allReports->count(),
            'lost' => $allReports->where('type', 'hilang')->where('status', '!=', 'Selesai')->count(),
            'found' => $allReports->where('type', 'ditemukan')->count(),
            'pending_verification' => Klaim::where('claim_status', 'Menunggu verifikasi')->count(),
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

        $categoryOrder = [
            'Aksesori' => 1,
            'Aksesoris' => 1,
            'Elektronik' => 2,
            'Tas & Dompet' => 3,
            'Lainnya' => 4,
        ];

        $categories = $allReports->pluck('category')
            ->unique()
            ->sortBy(fn (string $cat) => $categoryOrder[$cat] ?? 50)
            ->values();

        return view('admin.dashboard', [
            'reports' => $reports,
            'stats' => $stats,
            'categories' => $categories,
            'statuses' => $allReports->pluck('status')->unique()->values(),
            'filters' => [
                'q' => $search,
                'category' => $category,
                'status' => $status,
            ],
        ]);
    }
}
