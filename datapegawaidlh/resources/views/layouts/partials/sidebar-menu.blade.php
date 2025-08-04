<aside class="z-20 hidden w-64 overflow-y-auto bg-gray-800 md:block flex-shrink-0 text-white">
    <div class="py-4">
        <a class="ml-6 text-lg font-bold text-white" href="{{ route('dashboard') }}">SI-KEPEG</a>

        <ul class="mt-6">

            {{-- Menu Dashboard --}}
            <li class="relative px-4 py-3">
                <a class="inline-flex items-center w-full text-sm transition-colors duration-150 p-2 rounded-lg hover:bg-gray-700 hover:text-white {{ request()->routeIs('dashboard') ? 'bg-gray-700' : '' }}" href="{{ route('dashboard') }}">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span class="ml-4">Dashboard</span>
                </a>
            </li>

            {{-- Menu Super Admin --}}
            @hasrole('Super Admin')
            <li class="relative px-4 py-3">
                <a class="inline-flex items-center w-full text-sm transition-colors duration-150 p-2 rounded-lg hover:bg-gray-700 hover:text-white {{ request()->routeIs('users.*') ? 'bg-gray-700' : '' }}" href="{{ route('users.index') }}">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"></path>
                    </svg>
                    <span class="ml-4">Data User</span>
                </a>
            </li>
            <li class="relative px-4 py-3">
                <a class="inline-flex items-center w-full text-sm transition-colors duration-150 p-2 rounded-lg hover:bg-gray-700 hover:text-white {{ request()->routeIs('unit-kerja.*') ? 'bg-gray-700' : '' }}" href="{{ route('unit-kerja.index') }}">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                    </svg>
                    <span class="ml-4">Data Unit Kerja</span>
                </a>
            </li>
            @endhasrole

            {{-- Menu Admin Dinas --}}
            @hasrole('Admin Dinas')
            <li class="relative px-4 py-3" x-data="{ open: true }">
                <button @click="open = !open" class="inline-flex items-center justify-between w-full text-sm font-semibold p-2 rounded-lg hover:text-white hover:bg-gray-700">
                    <span class="inline-flex items-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span class="ml-4">Data Pegawai</span>
                    </span>
                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20" :class="{'rotate-180': open}">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
                <ul x-show="open" x-transition class="p-2 mt-2 space-y-2 text-sm font-medium bg-gray-700 rounded-md shadow-inner">
                    <li><a class="block px-2 py-1 rounded-md hover:bg-gray-600 hover:text-white" href="{{ route('pns.index') }}">PNS</a></li>
                    <li><a class="block px-2 py-1 rounded-md hover:bg-gray-600 hover:text-white" href="{{ route('pppk.index') }}">PPPK</a></li>
                    <li><a class="block px-2 py-1 rounded-md hover:bg-gray-600 hover:text-white" href="{{ route('ptk.index') }}">PTK</a></li>
                </ul>
            </li>

            {{-- Sistem Penjagaan --}}
            <li class="relative px-4 py-3" x-data="{ open: true }">
                <button @click="open = !open" class="inline-flex items-center justify-between w-full text-sm font-semibold p-2 rounded-lg hover:text-white hover:bg-gray-700">
                    <span class="inline-flex items-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="ml-4">Sistem Penjagaan</span>
                    </span>
                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20" :class="{'rotate-180': open}">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
                <ul x-show="open" x-transition class="p-2 mt-2 space-y-2 text-sm font-medium bg-gray-700 rounded-md shadow-inner">
                    <li><a class="block px-2 py-1 rounded-md hover:bg-gray-600 hover:text-white" href="{{ route('penjagaan.pangkat') }}">Pangkat Berkala</a></li>
                    <li><a class="block px-2 py-1 rounded-md hover:bg-gray-600 hover:text-white" href="{{ route('penjagaan.gaji') }}">Gaji Berkala</a></li>
                    <li><a class="block px-2 py-1 rounded-md hover:bg-gray-600 hover:text-white" href="{{ route('penjagaan.pensiun') }}">Pensiun</a></li>
                    <li><a class="block px-2 py-1 rounded-md hover:bg-gray-600 hover:text-white" href="{{ route('penjagaan.kontrak.pppk') }}">Kontrak PPPK</a></li>
                    <li><a class="block px-2 py-1 rounded-md hover:bg-gray-600 hover:text-white" href="{{ route('penjagaan.kontrak.ptk') }}">Kontrak PTK</a></li>
                </ul>
            </li>
            @endhasrole

        </ul>
    </div>
</aside>
