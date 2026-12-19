<?php

use App\Models\Barang;
use App\Models\Klaim;
use App\Models\Laporan;
use App\Models\Pengembalian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('lost and found report creation, validation, and admin status management work properly', function (): void {
    $this->seed();
    Storage::fake('public');

    $admin = User::where('role', 'admin')->firstOrFail();
    $student = User::where('email', '2210511001@mahasiswa.upnvj.ac.id')->firstOrFail();
    $initialKlaimsCount = Klaim::count();
    $initialReturnsCount = Pengembalian::count();

    // 1. Validasi input gagal jika field wajib kosong
    $this->actingAs($student)
        ->post(route('student.reports.store'), [])
        ->assertSessionHasErrors(['report_type', 'item_name', 'category', 'color', 'location', 'item_date', 'item_time', 'description', 'photo']);

    // 2. Mahasiswa membuat laporan barang hilang
    $this->actingAs($student)->post(route('student.reports.store'), [
        'report_type' => 'hilang',
        'item_name' => 'Jaket Almamater UPNVJ',
        'category' => 'Pakaian',
        'color' => 'Hijau',
        'location' => 'Gedung FIK',
        'item_date' => now()->format('Y-m-d'),
        'item_time' => '10:30',
        'description' => 'Jaket almamater ukuran L tertinggal di ruang kelas.',
        'photo' => UploadedFile::fake()->image('almamater.jpg'),
    ])->assertRedirect(route('student.reports.index'));

    $lostBarang = Barang::where('item_name', 'Jaket Almamater UPNVJ')->firstOrFail();
    $lostLaporan = Laporan::where('barang_id', $lostBarang->id)->firstOrFail();
    expect($lostLaporan->report_status)->toBe('Mencari')
        ->and(Storage::disk('public')->exists(str_replace('/storage/', '', $lostBarang->photo)))->toBeTrue();

    // 3. Mahasiswa membuat laporan barang ditemukan
    $this->actingAs($student)->post(route('student.reports.store'), [
        'report_type' => 'ditemukan',
        'item_name' => 'Powerbank Anker',
        'category' => 'Elektronik',
        'color' => 'Hitam',
        'location' => 'Kantin Bhineka',
        'item_date' => now()->format('Y-m-d'),
        'item_time' => '13:15',
        'description' => 'Powerbank 10000mAh ditemukan di meja kantin.',
        'photo' => UploadedFile::fake()->image('powerbank.png'),
    ])->assertRedirect(route('student.reports.index'));

    $foundBarang = Barang::where('item_name', 'Powerbank Anker')->firstOrFail();
    $foundLaporan = Laporan::where('barang_id', $foundBarang->id)->firstOrFail();
    expect($foundLaporan->report_status)->toBe('Diamankan');

    // Tampil di Laporan Saya & Galeri masing-masing
    $this->actingAs($student)->get(route('student.reports.index'))->assertOk()->assertSee('Jaket Almamater UPNVJ')->assertSee('Powerbank Anker');
    $this->actingAs($student)->get(route('student.items.lost'))->assertOk()->assertSee('Jaket Almamater UPNVJ');
    $this->actingAs($student)->get(route('student.items.found'))->assertOk()->assertSee('Powerbank Anker');

    // 4. Hak akses: mahasiswa tidak bisa akses kelola laporan admin
    $this->actingAs($student)->get(route('admin.reports.index'))->assertForbidden();
    $this->actingAs($student)->patch(route('admin.reports.updateStatus', $lostLaporan->id), ['report_status' => 'Selesai'])->assertForbidden();

    // 5. Admin melihat laporan & memperbarui status (tidak boleh set Selesai secara manual)
    $this->actingAs($admin)->get(route('admin.reports.index'))->assertOk()->assertSee($lostLaporan->report_code);
    $this->actingAs($admin)->get(route('admin.reports.show', $lostLaporan->id))->assertOk()->assertSee('Jaket Almamater UPNVJ');

    $this->actingAs($admin)
        ->patch(route('admin.reports.updateStatus', $lostLaporan->id), ['report_status' => 'Selesai'])
        ->assertSessionHasErrors('report_status');

    $this->actingAs($admin)
        ->patch(route('admin.reports.updateStatus', $lostLaporan->id), ['report_status' => 'Diamankan'])
        ->assertRedirect(route('admin.reports.show', $lostLaporan->id));

    expect($lostLaporan->fresh()->report_status)->toBe('Diamankan')
        ->and($lostBarang->fresh()->item_status)->toBe('Diamankan')
        ->and(Klaim::count())->toBe($initialKlaimsCount)
        ->and(Pengembalian::count())->toBe($initialReturnsCount);

    // 6. Hapus laporan oleh Admin: laporan belum Selesai tanpa riwayat berhasil dihapus, mahasiswa 403
    $this->actingAs($student)->delete(route('admin.reports.destroy', $foundLaporan->id))->assertForbidden();

    $this->actingAs($admin)
        ->delete(route('admin.reports.destroy', $foundLaporan->id))
        ->assertRedirect(route('admin.reports.index'));
    expect(Laporan::find($foundLaporan->id))->toBeNull();
});
