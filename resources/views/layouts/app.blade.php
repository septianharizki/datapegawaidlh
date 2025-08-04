<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Kepegawaian')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-900 text-white h-screen">
    <div class="flex flex-col md:flex-row h-screen w-full">
        <!-- Sidebar -->
        <aside class="w-full md:w-64 h-full bg-gray-800 shadow-2xl overflow-y-auto z-30 relative">
            <div class="py-4">
                <a class="ml-6 text-lg font-bold text-white" href="{{ route('dashboard') }}">PEGAWAI-DLH</a>
                <ul class="mt-6">
                    @include('layouts.partials.sidebar-menu')
                </ul>
            </div>
        </aside>

        <!-- Main content -->
        <div class="flex flex-col flex-1 bg-gray-100 text-gray-900 h-full overflow-hidden">
            @include('layouts.partials.header')

            <main class="flex-1 overflow-y-auto p-6 bg-gray-100">
                <div class="max-w-full mx-auto">
                    @if (session('success'))
                        <div class="px-4 py-3 mb-4 text-sm font-medium text-green-800 bg-green-100 rounded-lg shadow-md" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="px-4 py-3 mb-4 text-sm font-medium text-red-800 bg-red-100 rounded-lg shadow-md" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
