<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql' || $driver === 'mariadb') {
            DB::statement("ALTER TABLE barangs MODIFY COLUMN item_status ENUM('Mencari', 'Diamankan', 'Menunggu Pengambilan', 'Selesai') NOT NULL DEFAULT 'Mencari'");
            DB::statement("ALTER TABLE laporans MODIFY COLUMN report_status ENUM('Mencari', 'Diamankan', 'Menunggu Pengambilan', 'Selesai') NOT NULL DEFAULT 'Mencari'");

            return;
        }

        if ($driver === 'sqlite') {
            $barangs = DB::table('barangs')->get();
            $laporans = DB::table('laporans')->get();
            $klaims = DB::table('klaims')->get();
            $pengembalians = Schema::hasTable('pengembalians') ? DB::table('pengembalians')->get() : collect();

            Schema::disableForeignKeyConstraints();
            Schema::dropIfExists('pengembalians');
            Schema::dropIfExists('klaims');
            Schema::dropIfExists('laporans');
            Schema::dropIfExists('barangs');

            Schema::create('barangs', function (Blueprint $table): void {
                $table->id();
                $table->string('item_name');
                $table->string('category');
                $table->string('color')->nullable();
                $table->text('description');
                $table->enum('item_type', ['hilang', 'ditemukan']);
                $table->dateTime('item_date');
                $table->string('location');
                $table->string('detail_location')->nullable();
                $table->string('photo')->nullable();
                $table->enum('item_status', ['Mencari', 'Diamankan', 'Menunggu Pengambilan', 'Selesai'])->default('Mencari');
                $table->timestamps();
            });

            Schema::create('laporans', function (Blueprint $table): void {
                $table->id();
                $table->string('report_code')->unique();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('barang_id')->constrained('barangs')->cascadeOnDelete();
                $table->enum('report_type', ['hilang', 'ditemukan']);
                $table->dateTime('report_date');
                $table->string('contact_information')->nullable();
                $table->text('additional_notes')->nullable();
                $table->enum('report_status', ['Mencari', 'Diamankan', 'Menunggu Pengambilan', 'Selesai'])->default('Mencari');
                $table->timestamps();
            });

            Schema::create('klaims', function (Blueprint $table): void {
                $table->id();
                $table->string('claim_code')->unique();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('laporan_id')->constrained('laporans')->cascadeOnDelete();
                $table->dateTime('claim_date');
                $table->string('claimant_relation')->default('Pemilik langsung');
                $table->string('contact_information')->nullable();
                $table->string('ownership_proof')->nullable();
                $table->json('ownership_proof_files')->nullable();
                $table->text('additional_notes')->nullable();
                $table->enum('claim_status', ['Menunggu verifikasi', 'Disetujui', 'Ditolak'])->default('Menunggu verifikasi');
                $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
                $table->dateTime('verification_date')->nullable();
                $table->text('verification_notes')->nullable();
                $table->timestamps();
            });

            Schema::create('pengembalians', function (Blueprint $table): void {
                $table->id();
                $table->string('return_code')->unique();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('laporan_id')->constrained('laporans')->cascadeOnDelete();
                $table->dateTime('return_date');
                $table->string('contact_information')->nullable();
                $table->string('found_photo');
                $table->text('additional_notes');
                $table->enum('return_status', ['Menunggu verifikasi', 'Disetujui', 'Ditolak'])->default('Menunggu verifikasi');
                $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
                $table->dateTime('verification_date')->nullable();
                $table->text('verification_notes')->nullable();
                $table->timestamps();
            });

            foreach ($barangs as $row) {
                DB::table('barangs')->insert((array) $row);
            }
            foreach ($laporans as $row) {
                DB::table('laporans')->insert((array) $row);
            }
            foreach ($klaims as $row) {
                DB::table('klaims')->insert((array) $row);
            }
            foreach ($pengembalians as $row) {
                DB::table('pengembalians')->insert((array) $row);
            }

            Schema::enableForeignKeyConstraints();
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql' || $driver === 'mariadb') {
            DB::statement("ALTER TABLE barangs MODIFY COLUMN item_status ENUM('Mencari', 'Diamankan', 'Selesai') NOT NULL DEFAULT 'Mencari'");
            DB::statement("ALTER TABLE laporans MODIFY COLUMN report_status ENUM('Mencari', 'Diamankan', 'Selesai') NOT NULL DEFAULT 'Mencari'");
        }
    }
};
