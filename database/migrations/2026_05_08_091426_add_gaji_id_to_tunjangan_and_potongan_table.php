<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah kolom gaji_id ke tabel tunjangan
        Schema::table('tunjangan', function (Blueprint $table) {
            $table->foreignId('gaji_id')->nullable()->constrained('gaji')->onDelete('cascade')->after('karyawan_id');
        });

        // Tambah kolom gaji_id ke tabel potongan
        Schema::table('potongan', function (Blueprint $table) {
            $table->foreignId('gaji_id')->nullable()->constrained('gaji')->onDelete('cascade')->after('karyawan_id');
        });
    }

    public function down(): void
    {
        Schema::table('tunjangan', function (Blueprint $table) {
            $table->dropForeign(['gaji_id']);
            $table->dropColumn('gaji_id');
        });

        Schema::table('potongan', function (Blueprint $table) {
            $table->dropForeign(['gaji_id']);
            $table->dropColumn('gaji_id');
        });
    }
};
