<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Klaim;
use App\Models\Laporan;
use App\Models\Pengembalian;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoScenarioSeeder extends Seeder
{
    public function run(): void
    {
        $putri = User::where('email', '2210511001@mahasiswa.upnvj.ac.id')->firstOrFail();
        $bima = User::where('email', '2210511002@mahasiswa.upnvj.ac.id')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();

        // A. Barang Hilang
        $dompet = Barang::updateOrCreate(
            ['item_name' => 'Dompet Kulit Cokelat'],
            [
                'category' => 'Tas & Dompet',
                'color' => 'Cokelat',
                'description' => 'Dompet kulit lipat warna cokelat tua berisi kartu mahasiswa dan kartu akses perpustakaan.',
                'item_type' => 'hilang',
                'item_date' => '2026-12-15 10:15:00',
                'location' => 'Perpustakaan',
                'detail_location' => 'Perpustakaan Lt. 1 Area Loker',
                'photo' => 'https://images.unsplash.com/photo-1627123424574-724758594e93?auto=format&fit=crop&w=800&q=80',
                'item_status' => 'Mencari',
            ]
        );
        Laporan::updateOrCreate(
            ['report_code' => '#BRG-2501'],
            [
                'user_id' => $putri->id,
                'barang_id' => $dompet->id,
                'report_type' => 'hilang',
                'report_date' => '2026-12-15 10:15:00',
                'contact_information' => $putri->email,
                'report_status' => 'Mencari',
            ]
        );

        $tumbler = Barang::updateOrCreate(
            ['item_name' => 'Tumbler Hitam'],
            [
                'category' => 'Lainnya',
                'color' => 'Hitam',
                'description' => 'Tumbler stainless warna hitam doff kapasitas 500ml dengan stiker kecil di bagian tutup.',
                'item_type' => 'hilang',
                'item_date' => '2026-12-16 13:00:00',
                'location' => 'Gedung FIK',
                'detail_location' => 'Gedung FIK Ruang 204',
                'photo' => 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=800&q=80',
                'item_status' => 'Diamankan',
            ]
        );
        $lapTumbler = Laporan::updateOrCreate(
            ['report_code' => '#BRG-2502'],
            [
                'user_id' => $putri->id,
                'barang_id' => $tumbler->id,
                'report_type' => 'hilang',
                'report_date' => '2026-12-16 13:00:00',
                'contact_information' => $putri->email,
                'report_status' => 'Diamankan',
            ]
        );
        Pengembalian::updateOrCreate(
            ['return_code' => 'PGM-2026-101'],
            [
                'user_id' => $bima->id,
                'laporan_id' => $lapTumbler->id,
                'return_date' => '2026-12-16 15:30:00',
                'contact_information' => $bima->email,
                'found_photo' => 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=800&q=80',
                'additional_notes' => 'Ditemukan di meja baris depan Ruang 204 Gedung FIK setelah kelas siang.',
                'return_status' => 'Menunggu verifikasi',
            ]
        );

        $tasLaptop = Barang::updateOrCreate(
            ['item_name' => 'Tas Laptop Abu-abu'],
            [
                'category' => 'Tas & Dompet',
                'color' => 'Abu-abu',
                'description' => 'Tas ransel laptop 15 inci warna abu-abu dengan gantungan kunci tali hijau.',
                'item_type' => 'hilang',
                'item_date' => '2026-12-14 09:45:00',
                'location' => 'Kantin Bhineka',
                'detail_location' => 'Kantin Bhineka Meja Pojok',
                'photo' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=800&q=80',
                'item_status' => 'Selesai',
            ]
        );
        $lapTas = Laporan::updateOrCreate(
            ['report_code' => '#BRG-2503'],
            [
                'user_id' => $putri->id,
                'barang_id' => $tasLaptop->id,
                'report_type' => 'hilang',
                'report_date' => '2026-12-14 09:45:00',
                'contact_information' => $putri->email,
                'report_status' => 'Selesai',
            ]
        );
        Pengembalian::updateOrCreate(
            ['return_code' => 'PGM-2026-102'],
            [
                'user_id' => $bima->id,
                'laporan_id' => $lapTas->id,
                'return_date' => '2026-12-14 14:00:00',
                'contact_information' => $bima->email,
                'found_photo' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=800&q=80',
                'additional_notes' => 'Tas ditemukan di kursi Kantin Bhineka, isi lengkap dan sudah diserahkan.',
                'return_status' => 'Disetujui',
                'verified_by' => $putri->id,
                'verification_date' => '2026-12-14 16:00:00',
                'verification_notes' => 'Barang sudah diterima kembali oleh pemilik.',
            ]
        );

        // B. Barang Ditemukan
        $flashdisk = Barang::updateOrCreate(
            ['item_name' => 'Flashdisk Biru'],
            [
                'category' => 'Elektronik',
                'color' => 'Biru',
                'description' => 'Flashdisk USB 32GB warna biru metalik tertinggal di komputer lab.',
                'item_type' => 'ditemukan',
                'item_date' => '2026-12-17 11:20:00',
                'location' => 'Gedung FIK',
                'detail_location' => 'Lab Komputer FIK Lt. 2',
                'photo' => 'https://images.unsplash.com/photo-1597872200969-2b65d56bd16b?auto=format&fit=crop&w=800&q=80',
                'item_status' => 'Mencari',
            ]
        );
        Laporan::updateOrCreate(
            ['report_code' => '#BRG-2504'],
            [
                'user_id' => $putri->id,
                'barang_id' => $flashdisk->id,
                'report_type' => 'ditemukan',
                'report_date' => '2026-12-17 11:20:00',
                'contact_information' => $putri->email,
                'report_status' => 'Mencari',
            ]
        );

        $jamHitam = Barang::updateOrCreate(
            ['item_name' => 'Jam Tangan Hitam'],
            [
                'category' => 'Aksesori',
                'color' => 'Hitam',
                'description' => 'Jam tangan digital sport strap karet warna hitam ditemukan di area wudhu.',
                'item_type' => 'ditemukan',
                'item_date' => '2026-12-17 15:10:00',
                'location' => 'Masjid',
                'detail_location' => 'Masjid Kampus Area Wudhu',
                'photo' => 'https://images.unsplash.com/photo-1524805444758-089113d48a6d?auto=format&fit=crop&w=800&q=80',
                'item_status' => 'Diamankan',
            ]
        );
        $lapJamHitam = Laporan::updateOrCreate(
            ['report_code' => '#BRG-2505'],
            [
                'user_id' => $putri->id,
                'barang_id' => $jamHitam->id,
                'report_type' => 'ditemukan',
                'report_date' => '2026-12-17 15:10:00',
                'contact_information' => $putri->email,
                'report_status' => 'Diamankan',
            ]
        );
        Klaim::updateOrCreate(
            ['claim_code' => 'KLM-2026-101'],
            [
                'user_id' => $bima->id,
                'laporan_id' => $lapJamHitam->id,
                'claim_date' => '2026-12-17 17:00:00',
                'claimant_relation' => 'Pemilik langsung',
                'contact_information' => $bima->email,
                'ownership_proof' => '1 lampiran bukti kepemilikan',
                'ownership_proof_files' => ['/storage/claims/dummy-watch-proof.jpg'],
                'additional_notes' => 'Jam tangan tersebut milik saya yang tertinggal saat mengambil wudhu ashar.',
                'claim_status' => 'Menunggu verifikasi',
            ]
        );

        $earbuds = Barang::updateOrCreate(
            ['item_name' => 'Earbuds Putih'],
            [
                'category' => 'Elektronik',
                'color' => 'Putih',
                'description' => 'Earbuds wireless beserta charging case warna putih ditemukan di meja baca.',
                'item_type' => 'ditemukan',
                'item_date' => '2026-12-13 14:30:00',
                'location' => 'Perpustakaan',
                'detail_location' => 'Perpustakaan Lt. 3',
                'photo' => 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?auto=format&fit=crop&w=800&q=80',
                'item_status' => 'Selesai',
            ]
        );
        $lapEarbuds = Laporan::updateOrCreate(
            ['report_code' => '#BRG-2506'],
            [
                'user_id' => $putri->id,
                'barang_id' => $earbuds->id,
                'report_type' => 'ditemukan',
                'report_date' => '2026-12-13 14:30:00',
                'contact_information' => $putri->email,
                'report_status' => 'Selesai',
            ]
        );
        Klaim::updateOrCreate(
            ['claim_code' => 'KLM-2026-102'],
            [
                'user_id' => $bima->id,
                'laporan_id' => $lapEarbuds->id,
                'claim_date' => '2026-12-13 16:00:00',
                'claimant_relation' => 'Pemilik langsung',
                'contact_information' => $bima->email,
                'ownership_proof' => '1 lampiran bukti kepemilikan',
                'ownership_proof_files' => ['/storage/claims/dummy-earbuds-proof.jpg'],
                'additional_notes' => 'Earbuds milik saya, sudah saya tunjukkan koneksi Bluetooth di HP.',
                'claim_status' => 'Disetujui',
                'verified_by' => $admin->id,
                'verification_date' => '2026-12-13 18:00:00',
                'verification_notes' => 'Bukti kepemilikan sesuai dan disetujui admin.',
            ]
        );
    }
}
