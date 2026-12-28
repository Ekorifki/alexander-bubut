<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progres_pengerjaan', function (Blueprint $table) {
            $table->id('id_progres');
            $table->string('id_work_order', 30);
            $table->unsignedBigInteger('id_user_produksi');
            $table->timestamp('tanggal_update');
            $table->string('status_progres', 60); // Antrean | Proses | Selesai — Siap Verifikasi Admin
            $table->string('dokumentasi_progres')->nullable();
            $table->text('catatan_pengerjaan')->nullable();
            $table->timestamps();

            $table->foreign('id_work_order')->references('id_work_order')->on('work_orders')->cascadeOnDelete();
            $table->foreign('id_user_produksi')->references('id_user')->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progres_pengerjaan');
    }
};
