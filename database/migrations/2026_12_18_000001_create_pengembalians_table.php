<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalians');
    }
};
