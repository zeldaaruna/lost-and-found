<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $allReports = Laporan::with('barang')
            ->withCount(['klaims', 'pengembalians'])
            ->latest('report_date')
            ->get()
            ->map(function (Laporan $laporan): array {
                $barang = $laporan->barang;
                $isCompleted = $laporan->report_status === 'Selesai';
                $hasHistory = $laporan->klaims_count > 0 || $laporan->pengembalians_count > 0;
                $canDelete = ! $isCompleted && ! $hasHistory;
                $deleteReason = $isCompleted
                    ? 'Laporan berstatus Selesai tidak dapat dihapus.'
                    : ($hasHistory ? 'Laporan yang sudah memiliki riwayat klaim/pengembalian tidak dapat dihapus.' : '');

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
                    'can_delete' => $canDelete,
                    'delete_reason' => $deleteReason,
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

        $categories = $allReports->pluck('category')->unique()
            ->sortBy(fn (string $cat) => in_array(mb_strtolower($cat), ['lainnya', 'lain-lain'], true) ? 1 : 0)
            ->values();

        return view('admin.reports.index', [
            'reports' => $reports,
            'categories' => $categories,
            'statuses' => $allReports->pluck('status')->unique()->values(),
            'filters' => [
                'q' => $search,
                'type' => $type,
                'category' => $category,
                'status' => $status,
            ],
        ]);
    }

    public function show(int $id): View
    {
        $laporan = Laporan::with([
            'user',
            'barang',
            'pengembalians' => fn ($q) => $q->with('user')->latest('return_date'),
        ])->findOrFail($id);

        return view('admin.reports.show', [
            'laporan' => $laporan,
            'statuses' => ['Mencari', 'Diamankan', 'Menunggu Pengambilan'],
        ]);
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $laporan = Laporan::with('barang')->findOrFail($id);

        $validated = $request->validate([
            'report_status' => ['required', 'in:Mencari,Diamankan,Menunggu Pengambilan'],
        ], [
            'report_status.required' => 'Status laporan wajib dipilih.',
            'report_status.in' => 'Status laporan tidak valid. Status Selesai hanya melalui konfirmasi penyerahan barang.',
        ]);

        DB::transaction(function () use ($laporan, $validated): void {
            $laporan->update([
                'report_status' => $validated['report_status'],
            ]);

            $laporan->barang?->update([
                'item_status' => $validated['report_status'],
            ]);
        });

        return redirect()
            ->route('admin.reports.show', $laporan->id)
            ->with('status_message', "Status laporan {$laporan->report_code} berhasil diperbarui menjadi {$validated['report_status']}.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $laporan = Laporan::with('barang')
            ->withCount(['klaims', 'pengembalians'])
            ->findOrFail($id);

        if ($laporan->report_status === 'Selesai' || $laporan->klaims_count > 0 || $laporan->pengembalians_count > 0) {
            return redirect()
                ->route('admin.reports.index')
                ->withErrors(['delete' => 'Laporan tidak dapat dihapus karena sudah berstatus Selesai atau memiliki riwayat klaim/pengembalian.']);
        }

        $reportCode = $laporan->report_code;

        DB::transaction(function () use ($laporan): void {
            $barang = $laporan->barang;
            $laporan->delete();

            if ($barang && $barang->laporans()->count() === 0) {
                $barang->delete();
            }
        });

        return redirect()
            ->route('admin.reports.index')
            ->with('status_message', "Laporan {$reportCode} berhasil dihapus.");
    }
}
