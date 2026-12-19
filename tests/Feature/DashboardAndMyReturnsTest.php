<?php

use App\Models\Barang;
use App\Models\Laporan;
use App\Models\Pengembalian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('student dashboard displays at most three latest database items with valid detail links', function (): void {
    $student = User::create([
        'name' => 'Mahasiswa Uji',
        'email' => '2210511010@mahasiswa.upnvj.ac.id',
        'password' => Hash::make('password123'),
        'role' => 'mahasiswa',
    ]);

    $completed = Barang::create([
        'item_name' => 'Barang Sudah Selesai',
        'category' => 'Lainnya',
        'color' => 'Merah',
        'description' => 'Item sudah selesai',
        'item_type' => 'hilang',
        'item_date' => now()->subDays(5),
        'location' => 'Perpustakaan',
        'item_status' => 'Selesai',
    ]);

    $latestOne = Barang::create([
        'item_name' => 'Laptop Asus Terbaru',
        'category' => 'Elektronik',
        'color' => 'Silver',
        'description' => 'Item terbaru 1',
        'item_type' => 'hilang',
        'item_date' => now()->subHours(3),
        'location' => 'Gedung FIK',
        'item_status' => 'Mencari',
    ]);

    $latestTwo = Barang::create([
        'item_name' => 'Kartu Mahasiswa Terbaru',
        'category' => 'Dokumen',
        'color' => 'Biru',
        'description' => 'Item terbaru 2',
        'item_type' => 'ditemukan',
        'item_date' => now()->subHours(2),
        'location' => 'Kantin Bhineka',
        'item_status' => 'Diamankan',
    ]);

    $latestThree = Barang::create([
        'item_name' => 'Helm Hitam Terbaru',
        'category' => 'Aksesori',
        'color' => 'Hitam',
        'description' => 'Item terbaru 3',
        'item_type' => 'ditemukan',
        'item_date' => now()->subHour(),
        'location' => 'Parkiran',
        'item_status' => 'Diamankan',
    ]);

    $this->actingAs($student)
        ->get(route('student.dashboard'))
        ->assertOk()
        ->assertSee($latestOne->item_name)
        ->assertSee($latestTwo->item_name)
        ->assertSee($latestThree->item_name)
        ->assertSee(route('student.items.show', ['type' => 'hilang', 'id' => $latestOne->id]))
        ->assertSee(route('student.items.show', ['type' => 'ditemukan', 'id' => $latestTwo->id]))
        ->assertSee(route('student.items.show', ['type' => 'ditemukan', 'id' => $latestThree->id]))
        ->assertDontSee($completed->item_name)
        ->assertDontSee('Lihat semua');
});

test('my returns page scopes data to logged in student and supports filters and empty state', function (): void {
    $owner = User::create([
        'name' => 'Pemilik Laporan',
        'email' => '2210511020@mahasiswa.upnvj.ac.id',
        'password' => Hash::make('password123'),
        'role' => 'mahasiswa',
    ]);
    $finderA = User::create([
        'name' => 'Penemu A',
        'email' => '2210511021@mahasiswa.upnvj.ac.id',
        'password' => Hash::make('password123'),
        'role' => 'mahasiswa',
    ]);
    $finderB = User::create([
        'name' => 'Penemu B',
        'email' => '2210511022@mahasiswa.upnvj.ac.id',
        'password' => Hash::make('password123'),
        'role' => 'mahasiswa',
    ]);
    $emptyStudent = User::create([
        'name' => 'Mahasiswa Kosong',
        'email' => '2210511023@mahasiswa.upnvj.ac.id',
        'password' => Hash::make('password123'),
        'role' => 'mahasiswa',
    ]);

    $barang1 = Barang::create([
        'item_name' => 'Kalkulator Casio',
        'category' => 'Elektronik',
        'color' => 'Hitam',
        'description' => 'Kalkulator ilmiah',
        'item_type' => 'hilang',
        'item_date' => now()->subDay(),
        'location' => 'Gedung FIK',
        'item_status' => 'Mencari',
    ]);
    $laporan1 = Laporan::create([
        'report_code' => '#BRG-9001',
        'user_id' => $owner->id,
        'barang_id' => $barang1->id,
        'report_type' => 'hilang',
        'report_date' => now()->subDay(),
        'report_status' => 'Mencari',
    ]);

    $barang2 = Barang::create([
        'item_name' => 'Jaket Biru',
        'category' => 'Pakaian',
        'color' => 'Biru',
        'description' => 'Jaket kampus',
        'item_type' => 'hilang',
        'item_date' => now()->subDay(),
        'location' => 'Perpustakaan',
        'item_status' => 'Selesai',
    ]);
    $laporan2 = Laporan::create([
        'report_code' => '#BRG-9002',
        'user_id' => $owner->id,
        'barang_id' => $barang2->id,
        'report_type' => 'hilang',
        'report_date' => now()->subDay(),
        'report_status' => 'Selesai',
    ]);

    $pgmA1 = Pengembalian::create([
        'return_code' => 'PGM-2026-901',
        'user_id' => $finderA->id,
        'laporan_id' => $laporan1->id,
        'return_date' => now(),
        'found_photo' => '/storage/returns/test1.jpg',
        'additional_notes' => 'Ditemukan di kelas',
        'return_status' => 'Menunggu verifikasi',
    ]);

    $pgmA2 = Pengembalian::create([
        'return_code' => 'PGM-2026-902',
        'user_id' => $finderA->id,
        'laporan_id' => $laporan2->id,
        'return_date' => now(),
        'found_photo' => '/storage/returns/test2.jpg',
        'additional_notes' => 'Ditemukan di perpus',
        'return_status' => 'Disetujui',
    ]);

    $pgmB = Pengembalian::create([
        'return_code' => 'PGM-2026-903',
        'user_id' => $finderB->id,
        'laporan_id' => $laporan1->id,
        'return_date' => now(),
        'found_photo' => '/storage/returns/test3.jpg',
        'additional_notes' => 'Milik penemu B',
        'return_status' => 'Ditolak',
    ]);

    // Hanya menampilkan pengajuan milik finderA, tidak menampilkan milik finderB
    $this->actingAs($finderA)
        ->get(route('student.returns.index'))
        ->assertOk()
        ->assertSee('PGM-2026-901')
        ->assertSee('PGM-2026-902')
        ->assertSee(route('student.returns.show', $pgmA1->id))
        ->assertDontSee($pgmB->return_code);

    // Filter pencarian, kategori, dan status
    $this->actingAs($finderA)
        ->get(route('student.returns.index', ['q' => 'Kalkulator', 'category' => 'Elektronik', 'status' => 'Menunggu verifikasi']))
        ->assertOk()
        ->assertSee('PGM-2026-901')
        ->assertDontSee('PGM-2026-902');

    // Kondisi kosong ketika mahasiswa belum memiliki pengajuan
    $this->actingAs($emptyStudent)
        ->get(route('student.returns.index'))
        ->assertOk()
        ->assertSee('Tidak ada pengajuan pengembalian');
});
