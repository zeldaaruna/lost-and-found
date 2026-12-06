<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporans', function (Blueprint $table): void {
            $table->id();
            $table->string('report_code')->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('barang_id')->constrained('barangs')->cascadeOnDelete();
            $table->enum('report_type', ['hilang', 'ditemukan']);
            $table->dateTime('report_date');
            $table->string('contact_information')->nullable();
            $table->text('additional_notes')->nullable();
            $table->enum('report_status', ['Mencari', 'Diamankan', 'Selesai'])->default('Mencari');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};
