<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;
    protected $fillable = [
        'nama_lengkap', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin',
        'pendidikan_terakhir', 'jabatan', 'unit_kerja_id', 'status', 'nip',
        'pangkat', 'gol_ruang', 'tmt_pangkat', 'tmt_gaji_berkala',
        'masa_kerja_tahun', 'masa_kerja_bulan', 'latihan_jabatan', 'nik', 'npwp',
        'tmt_awal_bekerja', 'upah', 'nomor_kontrak', 'tmt_kontrak_mulai',
        'tmt_kontrak_selesai', 'no_urut_sk', 'no_hp', 'lokasi_kerja',
    ];

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }
}
