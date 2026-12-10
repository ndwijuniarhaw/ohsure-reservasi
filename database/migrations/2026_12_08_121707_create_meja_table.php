<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('area_id')->constrained('area')->cascadeOnDelete();
            $table->string('nama_meja', 100);
            $table->unsignedInteger('kapasitas');
            $table->unsignedInteger('harga_booking')->default(0);
            $table->unsignedInteger('minimal_order')->default(0);
            $table->unsignedInteger('stok')->default(1);
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meja');
    }
};