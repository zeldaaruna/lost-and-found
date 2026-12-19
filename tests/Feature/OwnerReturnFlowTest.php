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

test('owner-driven return flow satisfies all 10 business rules', function (): void {
    $this->seed();
    Storage::fake('public');

    $owner = User::where('email', '2210511001@mahasiswa.upnvj.ac.id')->firstOrFail();
    $finderA = User::where('email', '2210511002@mahasiswa.upnvj.ac.id')->firstOrFail();
    $finderB = User::create([
        'name' => 'Penemu Dua',
        'email' => '2210511005@mahasiswa.upnvj.ac.id',
        'password' => Hash::make('password123'),
        'role' => 'mahasiswa',
    ]);
    $otherStudent = User::create([
        'name' => 'Mahasiswa Lain',
        'email' => '2210511004@mahasiswa.upnvj.ac.id',
        'password' => Hash::make('password123'),
        'role' => 'mahasiswa',
    ]);

    $barang = Barang::where('item_type', 'hilang')->firstOrFail();
    $laporan = Laporan::where('barang_id', $barang->id)->firstOrFail();

    // 1 & 2. Finder A submits return -> notification sent to owner
    $this->actingAs($finderA)->post(route('student.returns.store', $barang->id), [
        'ownership_proof' => UploadedFile::fake()->image('found1.jpg'),
        'additional_notes' => 'Ditemukan di meja perpustakaan',
    ])->assertRedirect(route('student.returns.index'));

    $pgm1 = Pengembalian::latest('id')->firstOrFail();

    // 3. Owner can view detail, photo, finder identity, and notes
    $this->actingAs($owner)
        ->get(route('student.returns.show', $pgm1->id))
        ->assertOk()
        ->assertSee('Bima Pratama')
        ->assertSee('Ditemukan di meja perpustakaan');

    // 9. Non-owner cannot view or decide
    $this->actingAs($otherStudent)->get(route('student.returns.show', $pgm1->id))->assertForbidden();
    $this->actingAs($otherStudent)->post(route('student.returns.decide', $pgm1->id), ['decision' => 'approve'])->assertForbidden();

    // 10. Owner cannot submit or approve their own return submission
    $this->actingAs($owner)->post(route('student.returns.store', $barang->id), [
        'ownership_proof' => UploadedFile::fake()->image('self.jpg'),
        'additional_notes' => 'Self submission',
    ])->assertForbidden();

    $selfPgm = Pengembalian::create([
        'return_code' => 'PGM-SELF-001',
        'user_id' => $owner->id,
        'laporan_id' => $laporan->id,
        'return_date' => now(),
        'contact_information' => $owner->email,
        'found_photo' => '/storage/returns/self.jpg',
        'additional_notes' => 'Self submission',
        'return_status' => 'Menunggu verifikasi',
    ]);
    $this->actingAs($owner)->post(route('student.returns.decide', $selfPgm->id), ['decision' => 'approve'])->assertForbidden();

    // 6 & 7. Owner rejects Finder A -> status Ditolak, laporan stays Mencari, history preserved, Finder B can submit
    $this->actingAs($owner)->post(route('student.returns.decide', $pgm1->id), [
        'decision' => 'reject',
        'verification_notes' => 'Bukan jam tangan saya',
    ])->assertSessionHasNoErrors();

    expect($pgm1->fresh()->return_status)->toBe('Ditolak')
        ->and($laporan->fresh()->report_status)->toBe('Mencari');

    $this->actingAs($finderB)->post(route('student.returns.store', $barang->id), [
        'ownership_proof' => UploadedFile::fake()->image('found2.jpg'),
        'additional_notes' => 'Ada inisial AR di strap',
    ])->assertRedirect(route('student.returns.index'));

    $pgm2 = Pengembalian::where('user_id', $finderB->id)->firstOrFail();

    // 5. Owner approves Finder B -> status Disetujui & laporan becomes Selesai
    $this->actingAs($owner)->post(route('student.returns.decide', $pgm2->id), [
        'decision' => 'approve',
    ])->assertSessionHasNoErrors();

    expect($pgm2->fresh()->return_status)->toBe('Disetujui')
        ->and($laporan->fresh()->report_status)->toBe('Selesai')
        ->and($barang->fresh()->item_status)->toBe('Selesai');

    // 8. Prevent submitting or approving more than one return for a Selesai laporan
    $this->actingAs($finderA)->post(route('student.returns.store', $barang->id), [
        'ownership_proof' => UploadedFile::fake()->image('found3.jpg'),
        'additional_notes' => 'Pengajuan susulan',
    ])->assertForbidden();

    $pgm3 = Pengembalian::create([
        'return_code' => 'PGM-DUP-001',
        'user_id' => $finderA->id,
        'laporan_id' => $laporan->id,
        'return_date' => now(),
        'contact_information' => $finderA->email,
        'found_photo' => '/storage/returns/found3.jpg',
        'additional_notes' => 'Pengajuan susulan',
        'return_status' => 'Menunggu verifikasi',
    ]);
    $this->actingAs($owner)->post(route('student.returns.decide', $pgm3->id), ['decision' => 'approve'])
        ->assertSessionHasErrors('decision');
    expect($pgm3->fresh()->return_status)->toBe('Menunggu verifikasi');
});
