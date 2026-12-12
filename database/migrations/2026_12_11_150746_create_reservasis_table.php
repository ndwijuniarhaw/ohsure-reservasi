<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('meja_id')->constrained('meja')->cascadeOnDelete();
            $table->date('tanggal_reservasi');
            $table->time('jam_reservasi');
            $table->unsignedInteger('jumlah_unit')->default(1);
            $table->unsignedInteger('total_harga')->default(0);
            $table->text('catatan')->nullable();
            $table->enum('status', ['Dikonfirmasi', 'Selesai', 'Dibatalkan'])->default('Dikonfirmasi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};