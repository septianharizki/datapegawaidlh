@extends('layouts.app')
@section('title', $title)
@section('title-page', $title)

@section('content')
<div class="w-full overflow-hidden rounded-lg shadow-xs">
    <div class="w-full overflow-x-auto">
        <table class="w-full whitespace-no-wrap">
            <thead>
                <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                    <th class="px-4 py-3">Nama / NIP/NIK</th>
                    <th class="px-4 py-3">Jabatan</th>
                    <th class="px-4 py-3">TMT Terakhir / Tgl Lahir</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y">
                @forelse($pegawais as $pegawai)
                <tr class="text-gray-700">
                    <td class="px-4 py-3">
                        <p class="font-semibold">{{ $pegawai->nama_lengkap }}</p>
                        <p class="text-xs text-gray-600">{{ $pegawai->nip ?? $pegawai->nik }}</p>
                    </td>
                    <td class="px-4 py-3 text-sm">{{ $pegawai->jabatan }}</td>
                    <td class="px-4 py-3 text-sm">
                        @if(Str::contains($title, 'Pangkat'))
                            {{ $pegawai->tmt_pangkat ? \Carbon\Carbon::parse($pegawai->tmt_pangkat)->format('d M Y') : '-' }}
                        @elseif(Str::contains($title, 'Gaji'))
                            {{ $pegawai->tmt_gaji_berkala ? \Carbon\Carbon::parse($pegawai->tmt_gaji_berkala)->format('d M Y') : '-' }}
                        @elseif(Str::contains($title, 'Pensiun'))
                            {{ $pegawai->tanggal_lahir ? \Carbon\Carbon::parse($pegawai->tanggal_lahir)->format('d M Y') : '-' }}
                        @elseif(Str::contains($title, 'Kontrak'))
                            {{ $pegawai->tmt_kontrak_selesai ? \Carbon\Carbon::parse($pegawai->tmt_kontrak_selesai)->format('d M Y') : '-' }}
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="3" class="px-4 py-3 text-center">Tidak ada data pegawai dalam penjagaan.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3">{{ $pegawais->links() }}</div>
    </div>
</div>
@endsection
