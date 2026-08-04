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
        Schema::create('penyewaans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pelanggan_id')
                ->constrained('pelanggans')
                ->onDelete('cascade');

            $table->foreignId('mobil_id')
                ->constrained('mobils')
                ->onDelete('cascade');

            $table->date('tanggal_sewa');
            $table->date('tanggal_kembali');

            $table->decimal('total_harga', 12, 2);

            $table->enum('status', [
                'dipinjam',
                'selesai'
            ])->default('dipinjam');

            $table->enum('status_pembayaran', [
                'belum lunas',
                'lunas'
            ]);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penyewaans');
    }
};
