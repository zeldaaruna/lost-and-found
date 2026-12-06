<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('klaims', function (Blueprint $table): void {
            $table->id();
            $table->string('claim_code')->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('laporan_id')->constrained('laporans')->cascadeOnDelete();
            $table->dateTime('claim_date');
            $table->string('claimant_relation')->default('Pemilik langsung');
            $table->string('contact_information')->nullable();
            $table->string('ownership_proof')->nullable();
            $table->text('additional_notes')->nullable();
            $table->enum('claim_status', ['Menunggu verifikasi', 'Disetujui', 'Ditolak'])->default('Menunggu verifikasi');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('verification_date')->nullable();
            $table->text('verification_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('klaims');
    }
};
