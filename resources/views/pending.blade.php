<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menunggu Persetujuan - Pharma Stock</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap"
          rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f4f7fe; }
        .hero-bg { background: linear-gradient(135deg, #f59e0b 0%, #ea580c 50%, #0f172a 100%); }
        @keyframes fadeUp { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
        .fade-up { animation: fadeUp 0.6s ease forwards; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">
<div class="w-full max-w-md fade-up">

    <div class="bg-white rounded-[3rem] shadow-2xl shadow-orange-100 border border-orange-100 overflow-hidden">
        <div class="hero-bg p-8 text-white text-center relative overflow-hidden">
            <div class="relative z-10">
                <div class="w-20 h-20 bg-white/20 border-2 border-white/30 rounded-3xl
                            flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-clock text-4xl text-white"></i>
                </div>
                <h2 class="text-2xl font-black uppercase tracking-tight mb-1">Akses Tertunda</h2>
                <p class="text-orange-100 text-xs font-medium">Menunggu verifikasi dari Admin</p>
            </div>
        </div>

        <div class="p-8 text-center">
            <p class="text-slate-600 text-sm leading-relaxed mb-6">
                Halo <span class="font-black text-blue-600">@{{ Auth::user()->username }}</span>,<br>
                akun Anda sedang menunggu verifikasi dari Admin apotek.
            </p>

            <div class="space-y-3">
                <button onclick="window.location.reload()"
                    class="w-full py-4 bg-blue-600 text-white rounded-2xl font-black uppercase
                           text-xs tracking-widest hover:bg-blue-700 transition active:scale-95
                           flex items-center justify-center gap-2">
                    <i class="fas fa-sync-alt"></i> Cek Status Terbaru
                </button>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full py-4 bg-slate-100 text-slate-500 rounded-2xl font-black
                               uppercase text-xs tracking-widest hover:bg-rose-50 hover:text-rose-500
                               transition">
                        <i class="fas fa-sign-out-alt mr-1"></i> Keluar & Cek Nanti
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>