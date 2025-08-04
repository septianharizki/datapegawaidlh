<?php
namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PenjagaanController extends Controller
{
    public function pangkat()
    {
        $pegawais = Pegawai::where('status', 'PNS')
            ->whereNotNull('tmt_pangkat')
            ->where('tmt_pangkat', '<=', Carbon::now()->subYears(3))
            ->paginate(10);
        return view('penjagaan.index', ['pegawais' => $pegawais, 'title' => 'Penjagaan Pangkat Berkala']);
    }

    public function gaji()
    {
        $pegawais = Pegawai::where('status', 'PNS')
            ->whereNotNull('tmt_gaji_berkala')
            ->where('tmt_gaji_berkala', '<=', Carbon::now()->subYears(1))
            ->paginate(10);
        return view('penjagaan.index', ['pegawais' => $pegawais, 'title' => 'Penjagaan Gaji Berkala']);
    }

    public function pensiun()
    {
        $pegawais = Pegawai::where('status', 'PNS')
            ->whereNotNull('tanggal_lahir')
            ->where('tanggal_lahir', '<=', Carbon::now()->subYears(57))
            ->paginate(10);
        return view('penjagaan.index', ['pegawais' => $pegawais, 'title' => 'Penjagaan Pensiun']);
    }

    public function kontrakPppk()
    {
        $pegawais = Pegawai::where('status', 'PPPK')
            ->whereNotNull('tmt_kontrak_selesai')
            ->where('tmt_kontrak_selesai', '<=', Carbon::now()->addMonth())
            ->paginate(10);
        return view('penjagaan.index', ['pegawais' => $pegawais, 'title' => 'Penjagaan Kontrak PPPK']);
    }

    public function kontrakPtk()
    {
        $pegawais = Pegawai::where('status', 'PTK')
            ->whereNotNull('tmt_kontrak_selesai')
            ->where('tmt_kontrak_selesai', '<=', Carbon::now()->addMonth())
            ->paginate(10);
        return view('penjagaan.index', ['pegawais' => $pegawais, 'title' => 'Penjagaan Kontrak PTK']);
    }
}
