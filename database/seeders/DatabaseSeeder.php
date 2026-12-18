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
            ['email' => '2210511001@mahasiswa.upnvj.ac.id'],
            [
                'name' => 'Alya Ramadhani',
                'password' => Hash::make('password123'),
                'role' => 'mahasiswa',
            ]
        );

        User::updateOrCreate(
            ['email' => '2210511002@mahasiswa.upnvj.ac.id'],
            [
                'name' => 'Bima Pratama',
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

        $this->call(DemoScenarioSeeder::class);
    }
}
