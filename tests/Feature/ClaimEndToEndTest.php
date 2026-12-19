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

test('end-to-end found item claim flow works with proper authorization', function (): void {
    $this->seed();
    Storage::fake('public');

    $admin = User::where('role', 'admin')->firstOrFail();
    $finder = User::where('email', '2210511001@mahasiswa.upnvj.ac.id')->firstOrFail();
    $claimer = User::where('email', '2210511002@mahasiswa.upnvj.ac.id')->firstOrFail();
    $initialReturnsCount = Pengembalian::count();

    // 1. Mahasiswa melaporkan barang ditemukan
    $this->actingAs($finder)->post(route('student.reports.store'), [
        'report_type' => 'ditemukan',
        'item_name' => 'Tumbler Corkcicle Putih',
        'category' => 'Lainnya',
        'color' => 'Putih',
        'location' => 'Perpustakaan',
        'item_date' => now()->format('Y-m-d'),
        'item_time' => now()->format('H:i'),
        'description' => 'Tumbler putih ditemukan di meja lantai 1.',
        'photo' => UploadedFile::fake()->image('tumbler.jpg'),
    ])->assertRedirect(route('student.reports.index'));

    $barang = Barang::where('item_name', 'Tumbler Corkcicle Putih')->firstOrFail();
    $laporan = Laporan::where('barang_id', $barang->id)->firstOrFail();
    expect($laporan->report_status)->toBe('Diamankan');

    // 2. Mahasiswa lain mengajukan klaim
    $this->actingAs($claimer)->post(route('student.claims.store', $barang->id), [
        'ownership_proof' => UploadedFile::fake()->image('nota.jpg'),
        'additional_notes' => 'Ada stiker UPNVJ di bagian bawah.',
    ])->assertRedirect(route('student.claims.index'));

    $klaim1 = Klaim::where('laporan_id', $laporan->id)->firstOrFail();
    expect($klaim1->claim_status)->toBe('Menunggu verifikasi');

    // 3. Hak akses: mahasiswa tidak bisa akses halaman admin, admin bisa melihat daftar & detail klaim
    $this->actingAs($claimer)->get(route('admin.claims.index'))->assertForbidden();
    $this->actingAs($claimer)->post(route('admin.claims.verify', $klaim1->id), ['decision' => 'approve'])->assertForbidden();

    $this->actingAs($admin)->get(route('admin.claims.index'))->assertOk()->assertSee($klaim1->claim_code);
    $this->actingAs($admin)->get(route('admin.claims.show', $klaim1->id))->assertOk()->assertSee('Tumbler Corkcicle Putih');

    // 4. Admin menolak klaim (wajib catatan) -> status Ditolak, laporan tetap Diamankan
    $this->actingAs($admin)->post(route('admin.claims.verify', $klaim1->id), [
        'decision' => 'reject',
        'verification_notes' => '',
    ])->assertSessionHasErrors('verification_notes');

    $this->actingAs($admin)->post(route('admin.claims.verify', $klaim1->id), [
        'decision' => 'reject',
        'verification_notes' => 'Foto bukti kurang jelas.',
    ])->assertRedirect(route('admin.claims.show', $klaim1->id));

    expect($klaim1->fresh()->claim_status)->toBe('Ditolak')
        ->and($laporan->fresh()->report_status)->toBe('Diamankan');

    // 5. Pengajuan klaim baru disetujui -> status klaim Disetujui, laporan & barang menjadi Menunggu Pengambilan
    $this->actingAs($claimer)->post(route('student.claims.store', $barang->id), [
        'ownership_proof' => UploadedFile::fake()->image('nota2.jpg'),
        'additional_notes' => 'Foto nota pembelian asli.',
    ])->assertRedirect(route('student.claims.index'));

    $klaim2 = Klaim::where('laporan_id', $laporan->id)->latest('id')->firstOrFail();

    // Klaim yang belum disetujui tidak dapat dikonfirmasi penyerahannya
    $this->actingAs($admin)->post(route('admin.claims.handover', $klaim2->id))
        ->assertSessionHasErrors('handover');

    $this->actingAs($admin)->post(route('admin.claims.verify', $klaim2->id), [
        'decision' => 'approve',
    ])->assertRedirect(route('admin.claims.show', $klaim2->id));

    expect($klaim2->fresh()->claim_status)->toBe('Disetujui')
        ->and($laporan->fresh()->report_status)->toBe('Menunggu Pengambilan')
        ->and($barang->fresh()->item_status)->toBe('Menunggu Pengambilan');

    $this->actingAs($claimer)
        ->get(route('student.claims.index'))
        ->assertOk()
        ->assertSee('Menunggu Pengambilan');

    // Mahasiswa tidak dapat mengakses proses konfirmasi penyerahan
    $this->actingAs($claimer)->post(route('admin.claims.handover', $klaim2->id))->assertForbidden();

    // Admin mengonfirmasi penyerahan barang -> status laporan & barang menjadi Selesai
    $this->actingAs($admin)->post(route('admin.claims.handover', $klaim2->id))
        ->assertRedirect(route('admin.claims.show', $klaim2->id));

    expect($laporan->fresh()->report_status)->toBe('Selesai')
        ->and($barang->fresh()->item_status)->toBe('Selesai')
        ->and(Pengembalian::count())->toBe($initialReturnsCount);

    // Konfirmasi tidak dapat dilakukan dua kali
    $this->actingAs($admin)->post(route('admin.claims.handover', $klaim2->id))
        ->assertSessionHasErrors('handover');

    // 6. Detail Pengajuan Klaim mahasiswa: pemilik bisa akses, pengguna lain ditolak (403)
    $this->actingAs($claimer)
        ->get(route('student.claims.index'))
        ->assertOk()
        ->assertSee(route('student.claims.show', $klaim2->id))
        ->assertSee('Selesai');

    $this->actingAs($claimer)
        ->get(route('student.claims.show', $klaim2->id))
        ->assertOk()
        ->assertSee($klaim2->claim_code)
        ->assertSee('Tumbler Corkcicle Putih')
        ->assertSee('Selesai')
        ->assertDontSee('Setujui Klaim');

    $this->actingAs($finder)
        ->get(route('student.claims.show', $klaim2->id))
        ->assertForbidden();
});
