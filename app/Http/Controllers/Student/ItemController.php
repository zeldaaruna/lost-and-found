<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function lost(Request $request): View
    {
        return $this->renderGallery($request, 'hilang');
    }

    public function found(Request $request): View
    {
        return $this->renderGallery($request, 'ditemukan');
    }

    public function show(string $type, int $id): View
    {
        $barang = Barang::with('laporans.klaims')
            ->where('item_type', $type)
            ->findOrFail($id);

        $claimState = 'available';
        if ($type === 'ditemukan') {
            $statuses = $barang->laporans
                ->flatMap(fn ($laporan) => $laporan->klaims)
                ->pluck('claim_status');

            if ($statuses->contains('Disetujui')) {
                $claimState = 'approved';
            } elseif ($statuses->contains('Menunggu verifikasi')) {
                $claimState = 'pending';
            }
        }

        $isReporter = $barang->laporans->contains('user_id', auth()->id());

        return view('student.items.show', [
            'item' => $this->mapBarang($barang),
            'type' => $type,
            'claimState' => $claimState,
            'isReporter' => $isReporter,
        ]);
    }

    private function renderGallery(Request $request, string $type): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));
        $location = trim((string) $request->query('location', ''));
        $time = trim((string) $request->query('time', ''));

        $baseQuery = Barang::where('item_type', $type);

        $categories = (clone $baseQuery)->distinct()->pluck('category')
            ->sortBy(fn (string $cat) => in_array(mb_strtolower($cat), ['lainnya', 'lain-lain'], true) ? 1 : 0)
            ->values();
        $locations = (clone $baseQuery)->distinct()->pluck('location')->values();

        $items = $baseQuery
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search): void {
                $sub->where('item_name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            }))
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->when($location !== '', fn ($q) => $q->where('location', $location))
            ->when($time === 'hari_ini', fn ($q) => $q->whereDate('item_date', today()))
            ->when($time === 'minggu_ini', fn ($q) => $q->where('item_date', '>=', now()->subDays(7)))
            ->when($time === 'bulan_ini', fn ($q) => $q->where('item_date', '>=', now()->subDays(30)))
            ->orderByRaw("CASE WHEN item_status = 'Selesai' THEN 1 ELSE 0 END ASC")
            ->latest('created_at')
            ->get()
            ->map(fn (Barang $barang) => $this->mapBarang($barang));

        return view('student.items.gallery', [
            'type' => $type,
            'items' => $items,
            'categories' => $categories,
            'locations' => $locations,
            'filters' => [
                'q' => $search,
                'category' => $category,
                'location' => $location,
                'time' => $time,
            ],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function mapBarang(Barang $barang): array
    {
        $isLost = $barang->item_type === 'hilang';

        return [
            'id' => $barang->id,
            'type' => $barang->item_type,
            'item_status' => $barang->item_status,
            'status' => $isLost ? 'Hilang' : 'Ditemukan',
            'status_bg' => $isLost ? 'bg-red-100 text-red-700' : 'bg-lime-100 text-[#4d6f1f]',
            'category' => $barang->category,
            'color' => $barang->color ?? '-',
            'name' => $barang->item_name,
            'location' => $barang->location,
            'detail_location' => $barang->detail_location ?? $barang->location,
            'date' => $barang->item_date->format('d M Y'),
            'datetime' => $barang->item_date->format('d M • H:i'),
            'image' => $barang->photo ?? 'https://via.placeholder.com/600x400?text=No+Image',
            'description' => $barang->description,
        ];
    }
}
