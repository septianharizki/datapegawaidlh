<?php
namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;
use Carbon\Carbon; // Jangan lupa impor Carbon

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik Utama
        $totalPegawai = Pegawai::count();
        $totalPns = Pegawai::where('status', 'PNS')->count();
        $totalPppk = Pegawai::where('status', 'PPPK')->count();
        $totalPtk = Pegawai::where('status', 'PTK')->count();

        // Logika untuk Penjagaan (PNS)
        $satuTahunLagi = Carbon::now()->addYear();
        
        // Penjagaan Pangkat: TMT Pangkat + 4 tahun akan terjadi dalam setahun ke depan
        $penjagaanPangkat = Pegawai::where('status', 'PNS')
            ->whereNotNull('tmt_pangkat')
            ->where('tmt_pangkat', '<=', Carbon::now()->subYears(3)) // Minimal sudah 3 tahun
            ->where('tmt_pangkat', '>=', Carbon::now()->subYears(4)) // Belum lewat 4 tahun
            ->count();

        // Penjagaan Gaji: TMT Gaji + 2 tahun akan terjadi dalam setahun ke depan
        $penjagaanGaji = Pegawai::where('status', 'PNS')
            ->whereNotNull('tmt_gaji_berkala')
            ->where('tmt_gaji_berkala', '<=', Carbon::now()->subYears(1)) // Minimal sudah 1 tahun
            ->where('tmt_gaji_berkala', '>=', Carbon::now()->subYears(2)) // Belum lewat 2 tahun
            ->count();

        // Penjagaan Pensiun: Usia > 57 tahun (akan pensiun di usia 58)
        $penjagaanPensiun = Pegawai::where('status', 'PNS')
            ->whereNotNull('tanggal_lahir')
            ->where('tanggal_lahir', '<=', Carbon::now()->subYears(57))
            ->count();

        // Mengirim semua data ke view
        return view('dashboard', compact(
            'totalPegawai', 'totalPns', 'totalPppk', 'totalPtk',
            'penjagaanPangkat', 'penjagaanGaji', 'penjagaanPensiun'
        ));
    }
}
