@extends('layouts.app')

@section('title', 'Dashboard')
@section('title-page', 'Dashboard')

@section('content')
    <h3 class="text-xl font-semibold text-gray-700 mb-4">Statistik Utama</h3>
    <div class="grid gap-6 mb-8 md:grid-cols-2 xl:grid-cols-4">
        <!-- Card Total Pegawai -->
        <div class="flex items-center p-4 bg-white rounded-lg shadow-md">
            <div class="p-3 mr-4 text-blue-500 bg-blue-100 rounded-full">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path></svg>
            </div>
            <div><p class="mb-1 text-sm font-medium text-gray-600">Total Pegawai</p><p class="text-2xl font-semibold text-gray-700">{{ $totalPegawai }}</p></div>
        </div>
        <!-- Card PNS -->
        <div class="flex items-center p-4 bg-white rounded-lg shadow-md">
            <div class="p-3 mr-4 text-green-500 bg-green-100 rounded-full">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
            </div>
            <div><p class="mb-1 text-sm font-medium text-gray-600">Total PNS</p><p class="text-2xl font-semibold text-gray-700">{{ $totalPns }}</p></div>
        </div>
        <!-- Card PPPK -->
        <div class="flex items-center p-4 bg-white rounded-lg shadow-md">
            <div class="p-3 mr-4 text-orange-500 bg-orange-100 rounded-full">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
            </div>
            <div><p class="mb-1 text-sm font-medium text-gray-600">Total PPPK</p><p class="text-2xl font-semibold text-gray-700">{{ $totalPppk }}</p></div>
        </div>
        <!-- Card PTK -->
        <div class="flex items-center p-4 bg-white rounded-lg shadow-md">
            <div class="p-3 mr-4 text-teal-500 bg-teal-100 rounded-full">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
            </div>
            <div><p class="mb-1 text-sm font-medium text-gray-600">Total PTK</p><p class="text-2xl font-semibold text-gray-700">{{ $totalPtk }}</p></div>
        </div>
    </div>

    <h3 class="text-xl font-semibold text-gray-700 mb-4 mt-8">Sistem Penjagaan (PNS)</h3>
    <div class="grid gap-6 mb-8 md:grid-cols-2 xl:grid-cols-3">
        <div class="flex items-center p-4 bg-white rounded-lg shadow-md">
            <div class="p-3 mr-4 text-yellow-500 bg-yellow-100 rounded-full">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 11l3-3m0 0l3 3m-3-3v8m0-13a9 9 0 110 18 9 9 0 010-18z"></path></svg>
            </div>
            <div><p class="mb-1 text-sm font-medium text-gray-600">Penjagaan Kenaikan Pangkat</p><p class="text-2xl font-semibold text-gray-700">{{ $penjagaanPangkat }} <span class="text-base font-normal">Pegawai</span></p></div>
        </div>
        <div class="flex items-center p-4 bg-white rounded-lg shadow-md">
            <div class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v.01"></path></svg>
            </div>
            <div><p class="mb-1 text-sm font-medium text-gray-600">Penjagaan Gaji Berkala</p><p class="text-2xl font-semibold text-gray-700">{{ $penjagaanGaji }} <span class="text-base font-normal">Pegawai</span></p></div>
        </div>
        <div class="flex items-center p-4 bg-white rounded-lg shadow-md">
            <div class="p-3 mr-4 text-red-500 bg-red-100 rounded-full">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div><p class="mb-1 text-sm font-medium text-gray-600">Penjagaan Pensiun</p><p class="text-2xl font-semibold text-gray-700">{{ $penjagaanPensiun }} <span class="text-base font-normal">Pegawai</span></p></div>
        </div>
    </div>

    <div class="grid gap-6 mb-8 md:grid-cols-1">
        <div class="min-w-0 p-4 bg-white rounded-lg shadow-md">
            <h4 class="mb-4 font-semibold text-gray-800">Komposisi Pegawai</h4>
            <div class="h-80"><canvas id="employeeStatusChart"></canvas></div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        new Chart(document.getElementById('employeeStatusChart').getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['PNS', 'PPPK', 'PTK'],
                datasets: [{
                    data: [{{ $totalPns }}, {{ $totalPppk }}, {{ $totalPtk }}],
                    backgroundColor: ['#3b82f6', '#f97316', '#14b8a6'],
                    borderColor: '#ffffff',
                    borderWidth: 4
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: true, position: 'bottom' } } }
        });
    });
</script>
@endpush
