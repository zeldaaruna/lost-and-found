<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'mahasiswa@upnvj.ac.id'],
            [
                'name' => 'Mahasiswa UPNVJ',
                'password' => Hash::make('password123'),
                'role' => 'mahasiswa',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@upnvj.ac.id'],
            [
                'name' => 'Admin Lost & Found',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );
    }
}
