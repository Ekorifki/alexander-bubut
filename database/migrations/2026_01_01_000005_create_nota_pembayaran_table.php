<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nota_pembayaran', function (Blueprint $table) {
            $table->string('id_nota', 30)->primary();
            $table->string('id_work_order', 30)->unique();
            $table->unsignedBigInteger('id_user_admin');
            $table->date('tanggal_nota');
            $table->json('rincian_biaya');
            $table->decimal('total_biaya', 15, 2)->default(0);
            $table->string('status_pembayaran', 40)->default('Belum Bayar'); // Belum Bayar | Menunggu Validasi | DP | Lunas | Ditolak
            $table->string('bukti_pembayaran')->nullable();
            $table->timestamps();

            $table->foreign('id_work_order')->references('id_work_order')->on('work_orders')->cascadeOnDelete();
            $table->foreign('id_user_admin')->references('id_user')->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nota_pembayaran');
    }
};
