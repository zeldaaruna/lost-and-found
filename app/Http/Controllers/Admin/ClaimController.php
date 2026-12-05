<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClaimController extends Controller
{
    public function index(Request $request): View
    {
        $allClaims = collect($this->getClaimsWithSessionState());

        $search = trim((string) $request->query('q', ''));
        $type = trim((string) $request->query('type', ''));
        $category = trim((string) $request->query('category', ''));
        $status = trim((string) $request->query('status', ''));

        $claims = $allClaims
            ->when($search !== '', fn ($col) => $col->filter(
                fn (array $row) => str_contains(mb_strtolower($row['item_name']), mb_strtolower($search))
                    || str_contains(mb_strtolower($row['claim_code']), mb_strtolower($search))
                    || str_contains(mb_strtolower($row['claimant_name']), mb_strtolower($search))
            ))
            ->when($type !== '', fn ($col) => $col->where('item_type', $type))
            ->when($category !== '', fn ($col) => $col->where('category', $category))
            ->when($status !== '', fn ($col) => $col->where('status', $status))
            ->values();

        return view('admin.claims.index', [
            'claims' => $claims,
            'categories' => $allClaims->pluck('category')->unique()->values(),
            'statuses' => $allClaims->pluck('status')->unique()->values(),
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
        $claim = collect($this->getClaimsWithSessionState())->firstWhere('id', $id);

        abort_if(! $claim, 404);

        return view('admin.claims.show', [
            'claim' => $claim,
        ]);
    }

    public function verify(Request $request, int $id): RedirectResponse
    {
        $claim = collect($this->getClaimsWithSessionState())->firstWhere('id', $id);

        abort_if(! $claim, 404);

        $validated = $request->validate([
            'decision' => ['required', 'in:approve,reject'],
            'verification_notes' => ['required_if:decision,reject', 'nullable', 'string', 'max:500'],
        ], [
            'verification_notes.required_if' => 'Catatan atau alasan penolakan wajib diisi jika klaim ditolak.',
        ]);

        $newStatus = $validated['decision'] === 'approve' ? 'Disetujui' : 'Ditolak';
        $notes = trim((string) ($validated['verification_notes'] ?? ''));

        $overrides = session('admin_claim_overrides', []);
        $overrides[$id] = [
            'status' => $newStatus,
            'status_bg' => $newStatus === 'Disetujui'
                ? 'bg-[#edf8c6] text-[#4d6f1f]'
                : 'bg-red-100 text-red-700',
            'verification_notes' => $notes !== ''
                ? $notes
                : ($newStatus === 'Disetujui' ? 'Bukti kepemilikan sesuai dan disetujui admin.' : 'Ditolak oleh admin.'),
        ];
        session(['admin_claim_overrides' => $overrides]);

        return redirect()
            ->route('admin.claims.show', $id)
            ->with('status_message', "Klaim {$claim['claim_code']} berhasil diperbarui menjadi {$newStatus}.");
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function getClaimsWithSessionState(): array
    {
        $overrides = session('admin_claim_overrides', []);

        return array_map(function (array $claim) use ($overrides): array {
            if (isset($overrides[$claim['id']])) {
                return array_merge($claim, $overrides[$claim['id']]);
            }

            return $claim;
        }, $this->dummyClaims());
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function dummyClaims(): array
    {
        return [
            [
                'id' => 1,
                'claim_code' => '#KLM-2406',
                'item_name' => 'Jam Tangan Analog',
                'item_type' => 'hilang',
                'item_type_label' => 'Barang hilang',
                'category' => 'Aksesori',
                'location' => 'Perpustakaan Lt. 2',
                'date' => '12 Jun 2024',
                'item_description' => 'Jam tangan analog strap rantai warna silver, terakhir terlihat di meja baca Perpustakaan lantai 2 dekat area stopkontak.',
                'item_image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=400&q=80',
                'claimant_name' => 'Alya Ramadhani',
                'claimant_contact' => 'alya@mahasiswa.upnvj.ac.id',
                'claimant_relation' => 'Pemilik langsung',
                'evidence_summary' => '2 lampiran (Foto nota pembelian & foto jam dipakai)',
                'claim_description' => 'Saya membeli jam ini bulan Januari lalu dan terdapat goresan kecil di bagian clasp pengaitnya. Saya melampirkan foto saat jam masih saya gunakan.',
                'status' => 'Menunggu verifikasi',
                'status_bg' => 'bg-[#edf8c6] text-[#4d6f1f]',
                'verification_notes' => null,
            ],
            [
                'id' => 2,
                'claim_code' => '#KLM-2405',
                'item_name' => 'iPhone 12 Hitam',
                'item_type' => 'ditemukan',
                'item_type_label' => 'Barang ditemukan',
                'category' => 'Elektronik',
                'location' => 'Gedung FIK Lt. 3',
                'date' => '11 Jun 2024',
                'item_description' => 'iPhone 12 warna hitam dengan casing bening ditemukan di laci meja Ruang 302 Gedung FIK setelah kelas siang selesai.',
                'item_image' => 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?auto=format&fit=crop&w=400&q=80',
                'claimant_name' => 'Rizky Pratama',
                'claimant_contact' => 'rizky@mahasiswa.upnvj.ac.id',
                'claimant_relation' => 'Pemilik langsung',
                'evidence_summary' => '1 lampiran (Screenshot IMEI & dus HP)',
                'claim_description' => 'HP tersebut milik saya yang tertinggal setelah praktikum. Wallpaper layar kunci bergambar kucing putih.',
                'status' => 'Menunggu verifikasi',
                'status_bg' => 'bg-[#edf8c6] text-[#4d6f1f]',
                'verification_notes' => null,
            ],
            [
                'id' => 3,
                'claim_code' => '#KLM-2404',
                'item_name' => 'Dompet Kulit Hitam',
                'item_type' => 'hilang',
                'item_type_label' => 'Barang hilang',
                'category' => 'Aksesori',
                'location' => 'Kantin Bhineka',
                'date' => '10 Jun 2024',
                'item_description' => 'Dompet kulit lipat warna hitam berisi KTM UPNVJ dan beberapa kartu ATM.',
                'item_image' => 'https://images.unsplash.com/photo-1627123424574-724758594e93?auto=format&fit=crop&w=400&q=80',
                'claimant_name' => 'Nadia Putri',
                'claimant_contact' => 'nadia@mahasiswa.upnvj.ac.id',
                'claimant_relation' => 'Pemilik langsung',
                'evidence_summary' => '1 lampiran (Foto KTM)',
                'claim_description' => 'Di dalam dompet terdapat KTM atas nama Nadia Putri dan kartu e-money biru.',
                'status' => 'Disetujui',
                'status_bg' => 'bg-[#edf8c6] text-[#4d6f1f]',
                'verification_notes' => 'Bukti kepemilikan sesuai dengan deskripsi.',
            ],
        ];
    }
}
