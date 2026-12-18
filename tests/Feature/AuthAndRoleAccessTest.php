<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('authentication, role-based access control, and logout work properly', function (): void {
    $this->seed();

    $student = User::where('email', '2210511001@mahasiswa.upnvj.ac.id')->firstOrFail();
    $admin = User::where('email', 'admin@upnvj.ac.id')->firstOrFail();

    // 1. Kredensial salah / role tidak sesuai gagal login
    $this->post(route('login.submit'), [
        'email' => $student->email,
        'password' => 'salah123',
        'role' => 'mahasiswa',
    ])->assertSessionHasErrors('email');
    $this->assertGuest();

    $this->post(route('login.submit'), [
        'email' => $student->email,
        'password' => 'password123',
        'role' => 'admin',
    ])->assertSessionHasErrors('email');
    $this->assertGuest();

    // 2. Login mahasiswa berhasil & diarahkan ke student.dashboard
    $this->post(route('login.submit'), [
        'email' => $student->email,
        'password' => 'password123',
        'role' => 'mahasiswa',
    ])->assertRedirect(route('student.dashboard'));
    $this->assertAuthenticatedAs($student);

    // 3. Mahasiswa tidak dapat mengakses halaman admin
    $this->get(route('admin.dashboard'))->assertForbidden();
    $this->get(route('admin.reports.index'))->assertForbidden();
    $this->get(route('admin.claims.index'))->assertForbidden();

    // 4. Logout mahasiswa & akses halaman terproteksi setelah logout diarahkan ke login
    $this->post(route('logout'))->assertRedirect(route('login'));
    $this->assertGuest();
    $this->get(route('student.dashboard'))->assertRedirect(route('login'));
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

    // 5. Login admin berhasil & diarahkan ke admin.dashboard
    $this->post(route('login.submit'), [
        'email' => $admin->email,
        'password' => 'admin123',
        'role' => 'admin',
    ])->assertRedirect(route('admin.dashboard'));
    $this->assertAuthenticatedAs($admin);

    // 6. Admin tidak dapat mengakses halaman mahasiswa
    $this->get(route('student.dashboard'))->assertForbidden();
    $this->get(route('student.reports.index'))->assertForbidden();

    // 7. Logout admin
    $this->post(route('logout'))->assertRedirect(route('login'));
    $this->assertGuest();
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
});
