<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Klaim;
use App\Models\Laporan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $student = User::updateOrCreate(
            ['email' => '2210511001@mahasiswa.upnvj.ac.id'],
            [
                'name' => 'Alya Ramadhani',
                'password' => Hash::make('password123'),
                'role' => 'mahasiswa',
            ]
        );

        $bima = User::updateOrCreate(
            ['email' => '2210511002@mahasiswa.upnvj.ac.id'],
            [
                'name' => 'Bima Pratama',
                'password' => Hash::make('password123'),
                'role' => 'mahasiswa',
            ]
        );

        $admin = User::updateOrCreate(
            ['email' => 'admin@upnvj.ac.id'],
            [
                'name' => 'Admin Lost & Found',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        $jamTangan = Barang::updateOrCreate(
            ['item_name' => 'Jam Tangan Analog'],
            [
                'category' => 'Aksesori',
                'color' => 'Silver',
                'description' => 'Jam tangan analog strap rantai warna silver, terakhir terlihat di meja baca Perpustakaan lantai 2 dekat area stopkontak. Terdapat goresan halus di bagian clasp.',
                'item_type' => 'hilang',
                'item_date' => '2024-06-12 14:00:00',
                'location' => 'Perpustakaan',
                'detail_location' => 'Perpustakaan Lt. 2',
                'photo' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=800&q=80',
                'item_status' => 'Mencari',
            ]
        );

        $dompet = Barang::updateOrCreate(
            ['item_name' => 'Dompet Kulit Hitam'],
            [
                'category' => 'Aksesori',
                'color' => 'Hitam',
                'description' => 'Dompet kulit lipat warna hitam berisi KTM UPNVJ atas nama mahasiswa FIK dan beberapa kartu ATM. Terakhir diletakkan di meja makan Kantin Bhineka.',
                'item_type' => 'hilang',
                'item_date' => '2024-06-10 12:30:00',
                'location' => 'Kantin Bhineka',
                'detail_location' => 'Kantin Bhineka Meja Tengah',
                'photo' => 'https://images.unsplash.com/photo-1627123424574-724758594e93?auto=format&fit=crop&w=800&q=80',
                'item_status' => 'Selesai',
            ]
        );

        $iphone = Barang::updateOrCreate(
            ['item_name' => 'iPhone 12 Hitam'],
            [
                'category' => 'Elektronik',
                'color' => 'Hitam',
                'description' => 'iPhone 12 warna hitam dengan casing bening ditemukan di laci meja Ruang 302 Gedung FIK setelah kelas siang selesai. Layar dalam kondisi terkunci.',
                'item_type' => 'ditemukan',
                'item_date' => '2024-06-11 15:20:00',
                'location' => 'Gedung FIK',
                'detail_location' => 'Gedung FIK Lt. 3 Ruang 302',
                'photo' => 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?auto=format&fit=crop&w=800&q=80',
                'item_status' => 'Diamankan',
            ]
        );

        $lapJam = Laporan::updateOrCreate(
            ['report_code' => '#BRG-2406'],
            [
                'user_id' => $student->id,
                'barang_id' => $jamTangan->id,
                'report_type' => 'hilang',
                'report_date' => '2024-06-12 14:00:00',
                'contact_information' => $student->email,
                'report_status' => 'Mencari',
            ]
        );

        $lapIphone = Laporan::updateOrCreate(
            ['report_code' => '#BRG-2405'],
            [
                'user_id' => $student->id,
                'barang_id' => $iphone->id,
                'report_type' => 'ditemukan',
                'report_date' => '2024-06-11 15:20:00',
                'contact_information' => $student->email,
                'report_status' => 'Diamankan',
            ]
        );

        $lapDompet = Laporan::updateOrCreate(
            ['report_code' => '#BRG-2404'],
            [
                'user_id' => $student->id,
                'barang_id' => $dompet->id,
                'report_type' => 'hilang',
                'report_date' => '2024-06-10 12:30:00',
                'contact_information' => $student->email,
                'report_status' => 'Selesai',
            ]
        );

        Klaim::updateOrCreate(
            ['claim_code' => 'KLM-2024-018'],
            [
                'user_id' => $bima->id,
                'laporan_id' => $lapIphone->id,
                'claim_date' => '2024-06-14 09:00:00',
                'claimant_relation' => 'Pemilik langsung',
                'contact_information' => $student->email,
                'ownership_proof' => '1 lampiran (Screenshot IMEI & dus HP)',
                'additional_notes' => 'HP tersebut milik saya yang tertinggal setelah praktikum.',
                'claim_status' => 'Menunggu verifikasi',
            ]
        );

        Klaim::updateOrCreate(
            ['claim_code' => 'KLM-2024-019'],
            [
                'user_id' => $student->id,
                'laporan_id' => $lapJam->id,
                'claim_date' => '2024-06-13 10:30:00',
                'claimant_relation' => 'Pemilik langsung',
                'contact_information' => $student->email,
                'ownership_proof' => '2 lampiran (Foto nota pembelian & foto jam dipakai)',
                'additional_notes' => 'Terdapat goresan kecil di bagian clasp pengaitnya.',
                'claim_status' => 'Disetujui',
                'verified_by' => $admin->id,
                'verification_date' => '2024-06-13 16:00:00',
                'verification_notes' => 'Bukti kepemilikan sesuai dengan deskripsi.',
            ]
        );

        Klaim::updateOrCreate(
            ['claim_code' => 'KLM-2024-020'],
            [
                'user_id' => $student->id,
                'laporan_id' => $lapDompet->id,
                'claim_date' => '2024-06-12 11:00:00',
                'claimant_relation' => 'Pemilik langsung',
                'contact_information' => $student->email,
                'ownership_proof' => '1 lampiran (Foto KTM)',
                'additional_notes' => 'Di dalam dompet terdapat KTM dan kartu e-money.',
                'claim_status' => 'Ditolak',
                'verified_by' => $admin->id,
                'verification_date' => '2024-06-12 15:00:00',
                'verification_notes' => 'Bukti kepemilikan tidak cukup memadai.',
            ]
        );
    }
}
