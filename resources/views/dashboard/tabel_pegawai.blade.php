<div class="w-full overflow-x-auto">
    <table class="w-full whitespace-no-wrap">
        <thead>
            <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                <th class="px-4 py-3">Nama / NIP/NIK</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Jabatan</th>
                <th class="px-4 py-3">Unit Kerja</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y">
            @forelse($pegawais as $pegawai)
            <tr class="text-gray-700">
                <td class="px-4 py-3">
                    <p class="font-semibold">{{ $pegawai->nama_lengkap }}</p>
                    <p class="text-xs text-gray-600">{{ $pegawai->nip ?? $pegawai->nik }}</p>
                </td>
                <td class="px-4 py-3 text-sm">{{ $pegawai->status }}</td>
                <td class="px-4 py-3 text-sm">{{ $pegawai->jabatan }}</td>
                <td class="px-4 py-3 text-sm">{{ $pegawai->unitKerja->nama_unit_kerja ?? 'N/A' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-4 py-10 text-center text-gray-500">Tidak ada data untuk ditampilkan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3">
        {{ $pegawais->withQueryString()->links() }}
    </div>
</div>
