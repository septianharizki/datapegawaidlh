<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pegawais', function (Blueprint $table) {
            $table->id();

            // --- Kolom Umum untuk Semua Pegawai ---
            $table->string('nama_lengkap');
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('pendidikan_terakhir')->nullable();
            $table->string('jabatan');
            $table->foreignId('unit_kerja_id')->constrained('unit_kerjas')->onDelete('cascade');
            $table->enum('status', ['PNS', 'PPPK', 'PTK']);

            // --- Kolom Khusus PNS (nullable) ---
            $table->string('nip')->unique()->nullable();
            $table->string('pangkat')->nullable();
            $table->string('gol_ruang')->nullable();
            $table->date('tmt_pangkat')->nullable();
            $table->date('tmt_gaji_berkala')->nullable();
            $table->integer('masa_kerja_tahun')->nullable();
            $table->integer('masa_kerja_bulan')->nullable();

            // --- Kolom Khusus PTK (nullable) ---
            $table->string('nik')->unique()->nullable();
            $table->string('npwp')->nullable();
            $table->date('tmt_awal_bekerja')->nullable();
            $table->integer('upah')->nullable();

            // --- Kolom Khusus PPPK (nullable) ---
            $table->string('nomor_kontrak')->nullable();
            $table->date('tmt_kontrak_mulai')->nullable();
            $table->date('tmt_kontrak_selesai')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pegawais');
    }
};
