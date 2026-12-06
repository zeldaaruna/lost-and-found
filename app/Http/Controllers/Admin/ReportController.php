<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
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

        $search = trim((string) $request->query('q', ''));
        $type = trim((string) $request->query('type', ''));
        $category = trim((string) $request->query('category', ''));
        $status = trim((string) $request->query('status', ''));

        $reports = $allReports
            ->when($search !== '', fn ($col) => $col->filter(
                fn (array $row) => str_contains(mb_strtolower($row['name']), mb_strtolower($search))
                    || str_contains(mb_strtolower($row['report_code']), mb_strtolower($search))
                    || str_contains(mb_strtolower($row['location']), mb_strtolower($search))
            ))
            ->when($type !== '', fn ($col) => $col->where('type', $type))
            ->when($category !== '', fn ($col) => $col->where('category', $category))
            ->when($status !== '', fn ($col) => $col->where('status', $status))
            ->values();

        return view('admin.reports.index', [
            'reports' => $reports,
            'categories' => $allReports->pluck('category')->unique()->values(),
            'statuses' => $allReports->pluck('status')->unique()->values(),
            'filters' => [
                'q' => $search,
                'type' => $type,
                'category' => $category,
                'status' => $status,
            ],
        ]);
    }
}
