<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('pegawais', function (Blueprint $table) {
            $table->string('latihan_jabatan')->nullable()->after('masa_kerja_bulan');
        });
    }
    public function down(): void {
        Schema::table('pegawais', function (Blueprint $table) {
            $table->dropColumn('latihan_jabatan');
        });
    }
};