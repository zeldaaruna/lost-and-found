<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Laporan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $userId = (int) auth()->id();

        $myReports = Laporan::with('barang')
            ->withCount('pengembalians')
            ->where('user_id', $userId)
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
                    'pengembalians_count' => $laporan->pengembalians_count,
                ];
            });

        $stats = [
            'total' => $myReports->count(),
            'in_progress' => $myReports->whereIn('status', ['Mencari', 'Diamankan'])->count(),
            'completed' => $myReports->where('status', 'Selesai')->count(),
        ];

        $search = trim((string) $request->query('q', ''));
        $type = trim((string) $request->query('type', ''));
        $category = trim((string) $request->query('category', ''));
        $status = trim((string) $request->query('status', ''));

        $reports = $myReports
            ->when($search !== '', fn ($col) => $col->filter(
                fn (array $row) => str_contains(mb_strtolower($row['name']), mb_strtolower($search))
                    || str_contains(mb_strtolower($row['report_code']), mb_strtolower($search))
                    || str_contains(mb_strtolower($row['location']), mb_strtolower($search))
            ))
            ->when($type !== '', fn ($col) => $col->where('type', $type))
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

        $categories = $myReports->pluck('category')
            ->unique()
            ->sortBy(fn (string $cat) => $categoryOrder[$cat] ?? 99)
            ->values();

        return view('student.reports.index', [
            'reports' => $reports,
            'stats' => $stats,
            'categories' => $categories,
            'statuses' => $myReports->pluck('status')->unique()->values(),
            'filters' => [
                'q' => $search,
                'type' => $type,
                'category' => $category,
                'status' => $status,
            ],
        ]);
    }

    public function create(Request $request): View
    {
        $type = in_array($request->query('type'), ['hilang', 'ditemukan'], true)
            ? (string) $request->query('type')
            : 'hilang';

        return view('student.reports.create', [
            'defaultType' => $type,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'report_type' => ['required', 'in:hilang,ditemukan'],
            'item_name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'color' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:150'],
            'item_date' => ['required', 'date'],
            'item_time' => ['required', 'date_format:H:i'],
            'description' => ['required', 'string', 'max:2000'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ], [
            'report_type.required' => 'Kategori laporan wajib dipilih.',
            'item_name.required' => 'Nama barang wajib diisi.',
            'category.required' => 'Jenis barang wajib dipilih.',
            'color.required' => 'Warna barang wajib diisi.',
            'location.required' => 'Lokasi wajib dipilih.',
            'item_date.required' => 'Tanggal wajib diisi.',
            'item_time.required' => 'Waktu wajib diisi.',
            'description.required' => 'Deskripsi detail barang wajib diisi.',
            'photo.required' => 'Foto barang wajib diunggah.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG atau PNG.',
            'photo.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $photoPath = Storage::disk('public')->putFile('barangs', $request->file('photo'));
        $photoUrl = '/storage/' . $photoPath;
        $dateTime = $validated['item_date'] . ' ' . $validated['item_time'] . ':00';
        $initialStatus = $validated['report_type'] === 'hilang' ? 'Mencari' : 'Diamankan';

        DB::transaction(function () use ($validated, $photoUrl, $dateTime, $initialStatus): void {
            $barang = Barang::create([
                'item_name' => $validated['item_name'],
                'category' => $validated['category'],
                'color' => $validated['color'],
                'description' => $validated['description'],
                'item_type' => $validated['report_type'],
                'item_date' => $dateTime,
                'location' => $validated['location'],
                'detail_location' => $validated['location'],
                'photo' => $photoUrl,
                'item_status' => $initialStatus,
            ]);

            $nextNumber = (Laporan::max('id') ?? 0) + 2407;

            Laporan::create([
                'report_code' => '#BRG-' . $nextNumber,
                'user_id' => auth()->id(),
                'barang_id' => $barang->id,
                'report_type' => $validated['report_type'],
                'report_date' => $dateTime,
                'contact_information' => auth()->user()?->email,
                'report_status' => $initialStatus,
            ]);
        });

        return redirect()
            ->route('student.reports.index')
            ->with('status_message', 'Laporan barang berhasil dikirim dan tercatat di sistem.');
    }
}
