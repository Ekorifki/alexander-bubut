<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_orders', function (Blueprint $table) {
            $table->string('id_work_order', 30)->primary();
            $table->unsignedBigInteger('id_pelanggan');
            $table->unsignedBigInteger('id_user');
            $table->date('tanggal_wo');
            $table->string('status_wo', 40)->default('Antrean'); // Antrean | Proses | Menunggu End Progress | Selesai
            $table->decimal('total_estimasi_biaya', 15, 2)->default(0);
            $table->string('qr_code_path')->nullable();
            $table->string('qr_token', 64)->unique();
            $table->timestamps();

            $table->foreign('id_pelanggan')->references('id_pelanggan')->on('pelanggan')->cascadeOnDelete();
            $table->foreign('id_user')->references('id_user')->on('users')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_orders');
    }
};
