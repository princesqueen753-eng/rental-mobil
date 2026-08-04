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
        Schema::create('mobils', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kategori_id')
                ->constrained('kategori_mobils')
                ->onDelete('cascade');

            $table->string('merk');
            $table->string('nama_mobil');
            $table->string('plat_nomor')->unique();
            $table->year('tahun');
            $table->decimal('harga_sewa', 10, 2);

            $table->enum('status', [
                'tersedia',
                'disewa'
            ])->default('tersedia');

            $table->string('foto')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mobils');
    }
};
