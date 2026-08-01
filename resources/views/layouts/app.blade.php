<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Supply Chain Koperasi Cisarendi - Manajemen Hasil Panen">
    <title>@yield('title', 'Dashboard') | SC Cisarendi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-[#0b1329] text-slate-100 font-['Outfit'] antialiased selection:bg-emerald-500 selection:text-white">
    <div class="flex h-screen overflow-hidden">
        {{-- SIDEBAR --}}
        @include('layouts.partials.sidebar')

        {{-- MAIN CONTENT --}}
        <div class="flex-1 flex flex-col overflow-hidden min-w-0 bg-[#0f172a]">
            {{-- HEADER --}}
            @include('layouts.partials.header')

            {{-- ALERTS / NOTIFICATIONS --}}
            @if(session('success'))
                <script>
                    document.addEventListener("DOMContentLoaded", () => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: '{{ session('success') }}',
                            confirmButtonColor: '#10b981',
                            background: '#1e293b',
                            color: '#f8fafc'
                        });
                    });
                </script>
            @endif

            @if(session('error'))
                <script>
                    document.addEventListener("DOMContentLoaded", () => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: '{{ session('error') }}',
                            confirmButtonColor: '#ef4444',
                            background: '#1e293b',
                            color: '#f8fafc'
                        });
                    });
                </script>
            @endif

            {{-- CONTENT AREA --}}
            <main class="flex-1 overflow-y-auto p-6 md:p-8 bg-[#0f172a]">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
