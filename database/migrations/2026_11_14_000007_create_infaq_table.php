<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('infaq', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('transaksi_id')->nullable()->unique()->constrained('transaksi_keuangan')->nullOnDelete();
            $table->decimal('jumlah', 15, 2);
            $table->string('metode_pembayaran', 50);
            $table->string('kode_pembayaran', 100)->unique();
            $table->enum('status', ['pending', 'berhasil', 'gagal', 'kedaluwarsa'])->default('pending');
            $table->dateTime('tanggal_infaq');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('infaq');
    }
};
