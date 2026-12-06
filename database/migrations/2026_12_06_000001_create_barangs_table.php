<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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
            $table->enum('item_status', ['Mencari', 'Diamankan', 'Selesai'])->default('Mencari');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};
