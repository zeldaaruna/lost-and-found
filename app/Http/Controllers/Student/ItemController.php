<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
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
        $item = collect($this->dummyItems())
            ->first(fn (array $row) => $row['type'] === $type && $row['id'] === $id);

        abort_if(! $item, 404);

        return view('student.items.show', [
            'item' => $item,
            'type' => $type,
        ]);
    }

    private function renderGallery(Request $request, string $type): View
    {
        $allByType = collect($this->dummyItems())->where('type', $type);

        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));
        $location = trim((string) $request->query('location', ''));
        $time = trim((string) $request->query('time', ''));

        $items = $allByType
            ->when($search !== '', fn ($col) => $col->filter(
                fn (array $item) => str_contains(mb_strtolower($item['name']), mb_strtolower($search))
                    || str_contains(mb_strtolower($item['category']), mb_strtolower($search))
                    || str_contains(mb_strtolower($item['location']), mb_strtolower($search))
            ))
            ->when($category !== '', fn ($col) => $col->where('category', $category))
            ->when($location !== '', fn ($col) => $col->where('location', $location))
            ->when($time !== '', fn ($col) => $col->where('time_bucket', $time))
            ->values();

        return view('student.items.gallery', [
            'type' => $type,
            'items' => $items,
            'categories' => $allByType->pluck('category')->unique()->values(),
            'locations' => $allByType->pluck('location')->unique()->values(),
            'filters' => [
                'q' => $search,
                'category' => $category,
                'location' => $location,
                'time' => $time,
            ],
        ]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function dummyItems(): array
    {
        return [
            [
                'id' => 1,
                'type' => 'hilang',
                'status' => 'Hilang',
                'status_bg' => 'bg-red-100 text-red-700',
                'category' => 'Aksesori',
                'color' => 'Silver',
                'name' => 'Jam Tangan Analog',
                'location' => 'Perpustakaan',
                'detail_location' => 'Perpustakaan Lt. 2',
                'date' => '12 Jun 2024',
                'datetime' => '12 Jun • 14:00',
                'time_bucket' => 'minggu_ini',
                'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=800&q=80',
                'description' => 'Jam tangan analog strap rantai warna silver, terakhir terlihat di meja baca Perpustakaan lantai 2 dekat area stopkontak. Terdapat goresan halus di bagian clasp.',
            ],
            [
                'id' => 2,
                'type' => 'hilang',
                'status' => 'Hilang',
                'status_bg' => 'bg-red-100 text-red-700',
                'category' => 'Aksesori',
                'color' => 'Hitam',
                'name' => 'Dompet Kulit Hitam',
                'location' => 'Kantin Bhineka',
                'detail_location' => 'Kantin Bhineka Meja Tengah',
                'date' => '10 Jun 2024',
                'datetime' => '10 Jun • 12:30',
                'time_bucket' => 'bulan_ini',
                'image' => 'https://images.unsplash.com/photo-1627123424574-724758594e93?auto=format&fit=crop&w=800&q=80',
                'description' => 'Dompet kulit lipat warna hitam berisi KTM UPNVJ atas nama mahasiswa FIK dan beberapa kartu ATM. Terakhir diletakkan di meja makan Kantin Bhineka.',
            ],
            [
                'id' => 3,
                'type' => 'ditemukan',
                'status' => 'Ditemukan',
                'status_bg' => 'bg-lime-100 text-[#4d6f1f]',
                'category' => 'Elektronik',
                'color' => 'Hitam',
                'name' => 'iPhone 12 Hitam',
                'location' => 'Gedung FIK',
                'detail_location' => 'Gedung FIK Lt. 3 Ruang 302',
                'date' => '11 Jun 2024',
                'datetime' => '11 Jun • 15:20',
                'time_bucket' => 'minggu_ini',
                'image' => 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?auto=format&fit=crop&w=800&q=80',
                'description' => 'iPhone 12 warna hitam dengan casing bening ditemukan di laci meja Ruang 302 Gedung FIK setelah kelas siang selesai. Layar dalam kondisi terkunci.',
            ],
        ];
    }
}
