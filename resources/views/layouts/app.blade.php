<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pharma Stock')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap"
          rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f4f7fe; font-size: 13px; }
        * { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .smooth-shadow { box-shadow: 0 10px 30px rgba(139,153,178,0.1); }
    </style>
    @stack('styles')
</head>
<body class="text-slate-800 flex min-h-screen">

    {{-- SIDEBAR --}}
    @include('layouts.sidebar')

    <main class="flex-1 p-6 md:p-10 lg:p-12 max-w-[1600px] mx-auto w-full">

        {{-- FLASH MESSAGE --}}
        @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 text-emerald-700 border border-emerald-100
                    rounded-2xl text-xs font-bold flex items-center gap-2">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="mb-6 p-4 bg-rose-50 text-rose-700 border border-rose-100
                    rounded-2xl text-xs font-bold flex items-center gap-2">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>