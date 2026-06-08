<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pharma Stock</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap"
          rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f4f7fe; }
        .hero-bg { background: linear-gradient(135deg, #1d4ed8 0%, #4338ca 50%, #0f172a 100%); }
        @keyframes fadeUp { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
        .fade-up { animation: fadeUp 0.6s ease forwards; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">
<div class="w-full max-w-md fade-up">

    <div class="text-center mb-8">
        <div class="inline-flex items-center gap-3 mb-2">
            <div class="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center
                        text-white shadow-xl shadow-blue-200">
                <i class="fas fa-pills text-xl"></i>
            </div>
        </div>
        <h1 class="text-3xl font-black text-slate-900 uppercase tracking-tight">
            Pharma<span class="text-blue-600">Stock</span>
        </h1>
        <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mt-1">
            Management System v2.0 (Laravel)
        </p>
    </div>

    <div class="bg-white rounded-[3rem] shadow-2xl shadow-blue-100 border border-slate-100 overflow-hidden">
        <div class="hero-bg p-8 text-white relative overflow-hidden">
            <h2 class="text-2xl font-black italic mb-1 relative z-10">Selamat Datang! 👋</h2>
            <p class="text-blue-100 text-xs font-medium relative z-10">
                Silakan masuk untuk mengelola stok obat hari ini.
            </p>
            <i class="fas fa-pills absolute -right-4 -bottom-4 text-[8rem] opacity-10"></i>
        </div>

        <div class="p-8">

            {{-- SUCCESS MESSAGE --}}
            @if(session('success'))
            <div class="mb-5 p-3 bg-emerald-50 text-emerald-600 text-xs font-bold rounded-xl
                        border border-emerald-100 flex items-center gap-2">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
            @endif

            {{-- ERROR MESSAGE --}}
            @if($errors->any())
            <div class="mb-5 p-3 bg-red-50 text-red-600 text-xs font-bold rounded-xl
                        border border-red-100 flex items-center gap-2">
                <i class="fas fa-exclamation-circle"></i>
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1 mb-2 block">
                        Username
                    </label>
                    <div class="relative">
                        <i class="fas fa-user absolute left-5 top-1/2 -translate-y-1/2 text-slate-300"></i>
                        <input type="text" name="username"
                               value="{{ old('username') }}"
                               placeholder="Masukkan username" required
                               class="w-full pl-12 pr-5 py-4 bg-slate-50 border border-slate-100
                                      rounded-2xl outline-none focus:ring-2 focus:ring-blue-500
                                      focus:bg-white transition text-sm font-bold
                                      @error('username') border-red-300 @enderror">
                    </div>
                </div>

                <div>
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1 mb-2 block">
                        Password
                    </label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-5 top-1/2 -translate-y-1/2 text-slate-300"></i>
                        <input type="password" name="password"
                               placeholder="••••••••" required
                               class="w-full pl-12 pr-5 py-4 bg-slate-50 border border-slate-100
                                      rounded-2xl outline-none focus:ring-2 focus:ring-blue-500
                                      focus:bg-white transition text-sm font-bold">
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-blue-600 text-white py-4 rounded-2xl font-black
                           shadow-lg shadow-blue-200 hover:bg-blue-700 active:scale-95
                           transition uppercase tracking-widest text-[10px]">
                    Masuk Sekarang <i class="fas fa-arrow-right ml-2 text-xs"></i>
                </button>
            </form>

            <div class="mt-6 text-center border-t border-slate-50 pt-6 space-y-3">
                <p class="text-sm text-slate-500">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-blue-600 font-bold hover:underline">
                        Daftar di sini
                    </a>
                </p>
                <a href="{{ route('landing') }}"
                   class="block text-blue-400 text-xs font-bold hover:text-blue-500 transition">
                    <i class="fas fa-store mr-1"></i> Cek Stok Tanpa Login
                </a>
            </div>
        </div>
    </div>

    <p class="text-center text-slate-400 text-[10px] font-bold uppercase tracking-[0.3em] mt-8">
        &copy; 2026 Pharma Stock 💊 (Laravel MVC)
    </p>
</div>
</body>
</html>