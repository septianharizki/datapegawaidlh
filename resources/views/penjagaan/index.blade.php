@extends('layouts.app')
@section('title', $title)
@section('title-page', $title)

@section('content')
<div class="w-full overflow-hidden rounded-lg shadow-xs">
    <div class="w-full overflow-x-auto">
        <table class="w-full whitespace-no-wrap">
            <thead>
                @if(Str::contains($title, 'Pangkat'))
                {{-- Header Tabel Khusus untuk Penjagaan Pangkat --}}
                <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                    <th class="px-4 py-3">Nama / NIP</th>
                    <th class="px-4 py-3">Gol Ruang</th>
                    <th class="px-4 py-3">Jabatan</th>
                    <th class="px-4 py-3">TMT Pangkat Terakhir</th>
                    <th class="px-4 py-3">TMT Berikutnya (Estimasi)</th>
                </tr>
                @else
                {{-- Header Tabel Standar untuk Penjagaan Lainnya --}}
                <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                    <th class="px-4 py-3">Nama / NIP/NIK</th>
                    <th class="px-4 py-3">Jabatan</th>
                    <th class="px-4 py-3">TMT Terakhir / Tgl Lahir</th>
                </tr>
                @endif
            </thead>
            <tbody class="bg-white divide-y">
                @forelse($pegawais as $pegawai)
                <tr class="text-gray-700">
                    @if(Str::contains($title, 'Pangkat'))
                    {{-- Isi Tabel Khusus untuk Penjagaan Pangkat --}}
                    <td class="px-4 py-3">
                        <p class="font-semibold">{{ $pegawai->nama_lengkap }}</p>
                        <p class="text-xs text-gray-600">{{ $pegawai->nip }}</p>
                    </td>
                    <td class="px-4 py-3 text-sm">{{ $pegawai->gol_ruang ?? '-' }}</td>
                    <td class="px-4 py-3 text-sm">{{ $pegawai->jabatan }}</td>
                    <td class="px-4 py-3 text-sm">{{ $pegawai->tmt_pangkat ? \Carbon\Carbon::parse($pegawai->tmt_pangkat)->format('d M Y') : '-' }}</td>
                    <td class="px-4 py-3 text-sm font-semibold text-red-600">
                        {{-- Menghitung otomatis TMT berikutnya (+4 tahun) --}}
                        {{ $pegawai->tmt_pangkat ? \Carbon\Carbon::parse($pegawai->tmt_pangkat)->addYears(4)->format('d M Y') : '-' }}
                    </td>
                    @else
                    {{-- Isi Tabel Standar untuk Penjagaan Lainnya --}}
                    <td class="px-4 py-3">
                        <p class="font-semibold">{{ $pegawai->nama_lengkap }}</p>
                        <p class="text-xs text-gray-600">{{ $pegawai->nip ?? $pegawai->nik }}</p>
                    </td>
                    <td class="px-4 py-3 text-sm">{{ $pegawai->jabatan }}</td>
                    <td class="px-4 py-3 text-sm">
                        @if(Str::contains($title, 'Gaji'))
                            {{ $pegawai->tmt_gaji_berkala ? \Carbon\Carbon::parse($pegawai->tmt_gaji_berkala)->format('d M Y') : '-' }}
                        @elseif(Str::contains($title, 'Pensiun'))
                            {{ $pegawai->tanggal_lahir ? \Carbon\Carbon::parse($pegawai->tanggal_lahir)->format('d M Y') : '-' }}
                        @elseif(Str::contains($title, 'Kontrak'))
                            {{ $pegawai->tmt_kontrak_selesai ? \Carbon\Carbon::parse($pegawai->tmt_kontrak_selesai)->format('d M Y') : '-' }}
                        @endif
                    </td>
                    @endif
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-3 text-center text-gray-500">Tidak ada data pegawai dalam penjagaan.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3">{{ $pegawais->links() }}</div>
    </div>
</div>
@endsection
