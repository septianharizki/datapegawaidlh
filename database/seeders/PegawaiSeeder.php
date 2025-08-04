<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pegawai;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PegawaiSeeder extends Seeder
{
    public function run(): void
    {
         // === DATA PNS (Sumber: DUK NEW 2025.xlsx) ===
        Pegawai::create([
            'nama_lengkap' => 'AHMAD HUSNA S.STP., MH.', 'nip' => '198109182000121001', 'status' => 'PNS',
            'pangkat' => 'PEMBINA UTAMA MUDA', 'gol_ruang' => 'IV/c', 'jabatan' => 'KEPALA DINAS', 'unit_kerja_id' => 1,
            'tmt_pangkat' => '2024-04-01', 'tmt_gaji_berkala' => '2024-10-01', 'pendidikan_terakhir' => 'S2', 'tanggal_lahir' => '1981-09-18', 'jenis_kelamin' => 'L'
        ]);
        Pegawai::create([
            'nama_lengkap' => 'VENI DEVIALESTI S.P., M.M.', 'nip' => '197402042000032005', 'status' => 'PNS',
            'pangkat' => 'PEMBINA TK. I', 'gol_ruang' => 'IV/b', 'jabatan' => 'SEKRETARIS', 'unit_kerja_id' => 1,
            'tmt_pangkat' => '2022-04-01', 'tmt_gaji_berkala' => '2024-03-01', 'pendidikan_terakhir' => 'S2', 'tanggal_lahir' => '1974-02-04', 'jenis_kelamin' => 'P'
        ]);
        Pegawai::create([
            'nama_lengkap' => 'Drs. AHMAD SYAIKHON MM.', 'nip' => '196905041990081001', 'status' => 'PNS',
            'pangkat' => 'PEMBINA', 'gol_ruang' => 'IV/a', 'jabatan' => 'KABID PENGENDALIAN', 'unit_kerja_id' => 1,
            'tmt_pangkat' => '2023-04-01', 'tmt_gaji_berkala' => '2023-01-01', 'pendidikan_terakhir' => 'S2', 'tanggal_lahir' => '1969-05-04', 'jenis_kelamin' => 'L'
        ]);
        Pegawai::create([
            'nama_lengkap' => 'DENIS ADIWIJAYA S.E.,M.M.', 'nip' => '197204041997031005', 'status' => 'PNS',
            'pangkat' => 'PEMBINA', 'gol_ruang' => 'IV/a', 'jabatan' => 'KABID PENATAAN', 'unit_kerja_id' => 1,
            'tmt_pangkat' => '2024-04-01', 'tmt_gaji_berkala' => '2024-01-01', 'pendidikan_terakhir' => 'S2', 'tanggal_lahir' => '1972-04-04', 'jenis_kelamin' => 'L'
        ]);
        Pegawai::create([
            'nama_lengkap' => 'SISWADi S.Sos', 'nip' => '197204121993031005', 'status' => 'PNS',
            'pangkat' => 'PENATA TK. I', 'gol_ruang' => 'III/d', 'jabatan' => 'KABID PENGELOLAAN SAMPAH', 'unit_kerja_id' => 1,
            'tmt_pangkat' => '2021-04-01', 'tmt_gaji_berkala' => '2025-02-01', 'pendidikan_terakhir' => 'S1', 'tanggal_lahir' => '1972-04-12', 'jenis_kelamin' => 'L'
        ]);
        Pegawai::create([
            'nama_lengkap' => 'Drs. HENDRAWAN., M.M', 'nip' => '196705131988011001', 'status' => 'PNS',
            'pangkat' => 'PEMBINA', 'gol_ruang' => 'IV/a', 'jabatan' => 'ANALIS KEBIJAKAN AHLI MUDA', 'unit_kerja_id' => 1,
            'tmt_pangkat' => '2019-04-01', 'tmt_gaji_berkala' => '2023-01-01', 'pendidikan_terakhir' => 'S2', 'tanggal_lahir' => '1967-05-13', 'jenis_kelamin' => 'L'
        ]);
        Pegawai::create([
            'nama_lengkap' => 'Dra. RITA APRIANA', 'nip' => '196804241994032005', 'status' => 'PNS',
            'pangkat' => 'PENATA TK. I', 'gol_ruang' => 'III/d', 'jabatan' => 'KASUBBAG UMUM & KEPEGAWAIAN', 'unit_kerja_id' => 1,
            'tmt_pangkat' => '2022-04-01', 'tmt_gaji_berkala' => '2023-03-01', 'pendidikan_terakhir' => 'S1', 'tanggal_lahir' => '1968-04-24', 'jenis_kelamin' => 'P'
        ]);
        Pegawai::create([
            'nama_lengkap' => 'IIN MUTMAINAH. S.T', 'nip' => '197906062006042023', 'status' => 'PNS',
            'pangkat' => 'PENATA', 'gol_ruang' => 'III/c', 'jabatan' => 'KASUBBAG KEUANGAN', 'unit_kerja_id' => 1,
            'tmt_pangkat' => '2022-04-01', 'tmt_gaji_berkala' => '2022-04-01', 'pendidikan_terakhir' => 'S1', 'tanggal_lahir' => '1979-06-06', 'jenis_kelamin' => 'P'
        ]);
        Pegawai::create([
            'nama_lengkap' => 'SUMARDI', 'nip' => '197004102008011017', 'status' => 'PNS',
            'pangkat' => 'JURU TINGKAT I', 'gol_ruang' => 'I/d', 'jabatan' => 'PELAKSANA', 'unit_kerja_id' => 2,
            'tmt_pangkat' => '2022-04-01', 'tmt_gaji_berkala' => '2023-05-01', 'pendidikan_terakhir' => 'SD', 'tanggal_lahir' => '1970-04-10', 'jenis_kelamin' => 'L'
        ]);
        Pegawai::create([
            'nama_lengkap' => 'SUYATNO', 'nip' => '197607112009021003', 'status' => 'PNS',
            'pangkat' => 'JURU TINGKAT I', 'gol_ruang' => 'I/d', 'jabatan' => 'SOPIR TRUK SAMPAH', 'unit_kerja_id' => 2,
            'tmt_pangkat' => '2022-10-01', 'tmt_gaji_berkala' => '2024-01-01', 'pendidikan_terakhir' => 'SD', 'tanggal_lahir' => '1976-07-11', 'jenis_kelamin' => 'L'
        ]);

        // === DATA PTK (Sumber: DATA PTK 2025 Januari ok.xlsx) ===
        Pegawai::create([
            'nama_lengkap' => 'PURWANTORO', 'nik' => '1803174804980002', 'status' => 'PTK',
            'jabatan' => 'Pengadministrasi Umum', 'unit_kerja_id' => 1, 'tmt_awal_bekerja' => '2004-01-01', 'upah' => 2000000,
            'pendidikan_terakhir' => 'D-1 KOMPUTER', 'tanggal_lahir' => '1978-09-29', 'jenis_kelamin' => 'L', 'lokasi_kerja' => 'KEPEGAWAIAN'
        ]);
        Pegawai::create([
            'nama_lengkap' => 'META YULIANI', 'nik' => '1871055507850005', 'status' => 'PTK',
            'jabatan' => 'Pengadministrasi Kebersihan', 'unit_kerja_id' => 1, 'tmt_awal_bekerja' => '2011-01-01', 'upah' => 2000000,
            'pendidikan_terakhir' => 'SMA', 'tanggal_lahir' => '1984-07-15', 'jenis_kelamin' => 'P', 'lokasi_kerja' => 'KEBERSIHAN'
        ]);
        Pegawai::create([
            'nama_lengkap' => 'FERDIYANTO', 'nik' => '1801133009870002', 'status' => 'PTK',
            'jabatan' => 'Kernet Truck Sampah', 'unit_kerja_id' => 2, 'tmt_awal_bekerja' => '2011-09-01', 'upah' => 2000000,
            'pendidikan_terakhir' => 'SMA', 'tanggal_lahir' => '1987-09-30', 'jenis_kelamin' => 'L', 'lokasi_kerja' => 'LABUHAN RATU'
        ]);
        Pegawai::create([
            'nama_lengkap' => 'IBNU AFFAN', 'nik' => '1871061006820012', 'status' => 'PTK',
            'jabatan' => 'Kernet Truck Sampah', 'unit_kerja_id' => 2, 'tmt_awal_bekerja' => '2011-01-01', 'upah' => 2000000,
            'pendidikan_terakhir' => 'SMP', 'tanggal_lahir' => '1982-06-10', 'jenis_kelamin' => 'L', 'lokasi_kerja' => 'RAJABASA'
        ]);
        Pegawai::create([
            'nama_lengkap' => 'SOLEH', 'nik' => '1807020212820002', 'status' => 'PTK',
            'jabatan' => 'Kernet Truck Sampah', 'unit_kerja_id' => 2, 'tmt_awal_bekerja' => '2011-01-01', 'upah' => 2000000,
            'pendidikan_terakhir' => 'SD', 'tanggal_lahir' => '1982-12-02', 'jenis_kelamin' => 'L', 'lokasi_kerja' => 'KEDATON'
        ]);
        Pegawai::create([
            'nama_lengkap' => 'SYAHRONI', 'nik' => '180708900007', 'status' => 'PTK',
            'jabatan' => 'Driver Alat Berat', 'unit_kerja_id' => 2, 'tmt_awal_bekerja' => '2023-02-01', 'upah' => 2000000,
            'pendidikan_terakhir' => 'TIDAK MEMILIKI IJAZAH', 'tanggal_lahir' => '1990-08-07', 'jenis_kelamin' => 'L', 'lokasi_kerja' => 'TPA BAKUNG'
        ]);
        Pegawai::create([
            'nama_lengkap' => 'KISWORO', 'nik' => '1801130101930013', 'status' => 'PTK',
            'jabatan' => 'Driver Alat Berat', 'unit_kerja_id' => 2, 'tmt_awal_bekerja' => '2023-02-01', 'upah' => 2000000,
            'pendidikan_terakhir' => 'TIDAK MEMILIKI IJAZAH', 'tanggal_lahir' => '1971-05-16', 'jenis_kelamin' => 'L', 'lokasi_kerja' => 'TKT'
        ]);
        Pegawai::create([
            'nama_lengkap' => 'MA\'RUF', 'nik' => '1871060305920009', 'status' => 'PTK',
            'jabatan' => 'Penyapu Jalan', 'unit_kerja_id' => 2, 'tmt_awal_bekerja' => '2023-09-01', 'upah' => 2000000,
            'pendidikan_terakhir' => 'SMP', 'tanggal_lahir' => '1991-05-03', 'jenis_kelamin' => 'L', 'lokasi_kerja' => 'KEDAMAIAN'
        ]);
        Pegawai::create([
            'nama_lengkap' => 'SUYATMI', 'nik' => '1871064404720002', 'status' => 'PTK',
            'jabatan' => 'Penyapu Jalan', 'unit_kerja_id' => 2, 'tmt_awal_bekerja' => '2011-01-01', 'upah' => 2000000,
            'pendidikan_terakhir' => 'SD', 'tanggal_lahir' => '1972-04-04', 'jenis_kelamin' => 'P', 'lokasi_kerja' => 'SUKABUMI'
        ]);
        Pegawai::create([
            'nama_lengkap' => 'SUKIRMAN', 'nik' => '1871061505700003', 'status' => 'PTK',
            'jabatan' => 'Penyapu Jalan', 'unit_kerja_id' => 2, 'tmt_awal_bekerja' => '2011-01-01', 'upah' => 2000000,
            'pendidikan_terakhir' => 'SD', 'tanggal_lahir' => '1970-05-15', 'jenis_kelamin' => 'L', 'lokasi_kerja' => 'SUKARAME'
        ]);

        // === DATA PPPK (Contoh) ===
        Pegawai::create([
            'nama_lengkap' => 'BUDI SANTOSO, S.Kom', 'nik' => '1871010101950001', 'status' => 'PPPK',
            'jabatan' => 'Pranata Komputer Ahli Pertama', 'unit_kerja_id' => 1, 'upah' => 4500000,
            'pendidikan_terakhir' => 'S1', 'tanggal_lahir' => '1995-01-01', 'jenis_kelamin' => 'L',
            'tmt_kontrak_mulai' => '2024-03-01', 'tmt_kontrak_selesai' => '2029-02-28'
        ]);
        Pegawai::create([
            'nama_lengkap' => 'SITI AMINAH, S.E.', 'nik' => '1871020202960002', 'status' => 'PPPK',
            'jabatan' => 'Analis Keuangan', 'unit_kerja_id' => 1, 'upah' => 4500000,
            'pendidikan_terakhir' => 'S1', 'tanggal_lahir' => '1996-02-02', 'jenis_kelamin' => 'P',
            'tmt_kontrak_mulai' => '2024-03-01', 'tmt_kontrak_selesai' => '2029-02-28'
        ]);
    }
}
