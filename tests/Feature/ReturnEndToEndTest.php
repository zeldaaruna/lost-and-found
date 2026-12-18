<?php

use App\Models\Barang;
use App\Models\Laporan;
use App\Models\Pengembalian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('end-to-end student return flow works with proper authorization', function (): void {
    $this->seed();
    Storage::fake('public');

    $owner = User::where('email', '2210511001@mahasiswa.upnvj.ac.id')->firstOrFail();
    $finder = User::where('email', '2210511002@mahasiswa.upnvj.ac.id')->firstOrFail();
    $outsider = User::create([
        'name' => 'Mahasiswa Luar',
        'email' => '2210511099@mahasiswa.upnvj.ac.id',
        'password' => Hash::make('password123'),
        'role' => 'mahasiswa',
    ]);

    // 1. Mahasiswa membuat laporan barang hilang
    $this->actingAs($owner)->post(route('student.reports.store'), [
        'report_type' => 'hilang',
        'item_name' => 'Kunci Motor Honda',
        'category' => 'Aksesori',
        'color' => 'Hitam',
        'location' => 'Parkiran',
        'item_date' => now()->format('Y-m-d'),
        'item_time' => now()->format('H:i'),
        'description' => 'Kunci motor dengan gantungan biru.',
        'photo' => UploadedFile::fake()->image('kunci.jpg'),
    ])->assertRedirect(route('student.reports.index'));

    $barang = Barang::where('item_name', 'Kunci Motor Honda')->firstOrFail();
    $laporan = Laporan::where('barang_id', $barang->id)->firstOrFail();
    expect($laporan->report_status)->toBe('Mencari');

    // 2. Mahasiswa lain mengajukan pengembalian
    $this->actingAs($finder)->post(route('student.returns.store', $barang->id), [
        'ownership_proof' => UploadedFile::fake()->image('temuan1.jpg'),
        'additional_notes' => 'Ditemukan di dekat pos satpam parkiran.',
    ])->assertRedirect(route('student.items.show', ['type' => 'hilang', 'id' => $barang->id]));

    $pgm1 = Pengembalian::where('laporan_id', $laporan->id)->firstOrFail();
    expect($pgm1->return_status)->toBe('Menunggu verifikasi');

    // 3. Pemilik laporan melihat Pengajuan Masuk (1) di Laporan Saya & daftar pengajuan masuk
    $this->actingAs($owner)
        ->get(route('student.reports.index'))
        ->assertOk()
        ->assertSee('Pengajuan Masuk (1)');

    $this->actingAs($owner)
        ->get(route('student.reports.returns', $laporan->id))
        ->assertOk()
        ->assertSee($pgm1->return_code)
        ->assertSee($finder->name);

    $this->actingAs($owner)
        ->get(route('student.returns.show', $pgm1->id))
        ->assertOk()
        ->assertSee('Ditemukan di dekat pos satpam parkiran.');

    // 6. Pengguna yang tidak berhak tidak dapat melihat atau mengambil keputusan
    $this->actingAs($outsider)->get(route('student.reports.returns', $laporan->id))->assertForbidden();
    $this->actingAs($outsider)->get(route('student.returns.show', $pgm1->id))->assertForbidden();
    $this->actingAs($outsider)->post(route('student.returns.decide', $pgm1->id), ['decision' => 'approve'])->assertForbidden();

    // 4 & 5a. Pemilik menolak pengajuan pertama -> status Ditolak, laporan tetap Mencari
    $this->actingAs($owner)->post(route('student.returns.decide', $pgm1->id), [
        'decision' => 'reject',
        'verification_notes' => 'Gantungan kunci berbeda.',
    ])->assertSessionHasNoErrors();

    expect($pgm1->fresh()->return_status)->toBe('Ditolak')
        ->and($laporan->fresh()->report_status)->toBe('Mencari');

    // 4 & 5b. Pengajuan baru masuk dan disetujui -> status Disetujui, laporan & barang Selesai
    $this->actingAs($finder)->post(route('student.returns.store', $barang->id), [
        'ownership_proof' => UploadedFile::fake()->image('temuan2.jpg'),
        'additional_notes' => 'Foto ulang dengan gantungan biru terlihat jelas.',
    ])->assertRedirect(route('student.items.show', ['type' => 'hilang', 'id' => $barang->id]));

    $pgm2 = Pengembalian::where('laporan_id', $laporan->id)->latest('id')->firstOrFail();

    $this->actingAs($owner)->post(route('student.returns.decide', $pgm2->id), [
        'decision' => 'approve',
    ])->assertSessionHasNoErrors();

    expect($pgm2->fresh()->return_status)->toBe('Disetujui')
        ->and($laporan->fresh()->report_status)->toBe('Selesai')
        ->and($barang->fresh()->item_status)->toBe('Selesai');
});
