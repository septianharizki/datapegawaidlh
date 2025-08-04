<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('pegawais', function (Blueprint $table) {
            $table->string('no_urut_sk')->nullable()->after('latihan_jabatan');
            $table->string('no_hp')->nullable()->after('no_urut_sk');
            $table->string('lokasi_kerja')->nullable()->after('no_hp');
        });
    }
    public function down(): void {
        Schema::table('pegawais', function (Blueprint $table) {
            $table->dropColumn(['no_urut_sk', 'no_hp', 'lokasi_kerja']);
        });
    }
};