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
        Schema::table('penyewaans', function (Blueprint $table) {

            $table->enum('status_bayar', [
                'belum lunas',
                'lunas'
            ])
                ->default('belum lunas')
                ->after('status');
        });
    }


    public function down(): void
    {
        Schema::table('penyewaans', function (Blueprint $table) {

            $table->dropColumn('status_bayar');
        });
    }
};
