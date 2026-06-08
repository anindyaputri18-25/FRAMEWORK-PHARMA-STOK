<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Stok Obat - Pharma Stock</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f4f7fe; }
    </style>
</head>
<body class="text-slate-800 min-h-screen flex flex-col">

    <nav class="bg-white border-b border-slate-100 py-5 px-6 md:px-12 flex justify-between items-center sticky top-0 z-50 shadow-sm">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-md">
                <i class="fas fa-pills text-lg"></i>
            </div>
            <h1 class="text-xl font-black text-slate-900 tracking-tight uppercase">Pharma <span class="text-blue-600">Stock</span></h1>
        </div>
        <a href="{{ route('login') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2.5 rounded-full text-xs uppercase tracking-wider shadow-md transition">
            <i class="fas fa-sign-in-alt mr-1"></i> Login Staff
        </a>
    </nav>

    <header class="bg-gradient-to-br from-blue-700 to-indigo-900 text-white text-center py-16 px-4">
        <h2 class="text-3xl md:text-4xl font-black mb-3">Cari Ketersediaan Obat</h2>
        <p class="text-blue-100 text-sm max-w-md mx-auto mb-8 font-medium">Layanan publik terintegrasi untuk mengecek ketersediaan stok obat secara real-time.</p>
        
        <form method="GET" action="{{ route('landing') }}" class="max-w-xl mx-auto relative">
            <i class="fas fa-search absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
            <input type="text" name="search" value="{{ $search }}" placeholder="Ketik nama obat di sini... (Contoh: Paracetamol)" 
                   class="w-full pl-14 pr-32 py-4 bg-white text-slate-800 rounded-2xl outline-none shadow-xl text-sm font-bold placeholder-slate-400 focus:ring-2 focus:ring-blue-400 transition">
            <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 bg-slate-900 hover:bg-slate-800 text-white px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition">
                Cari
            </button>
        </form>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto p-6 md:p-12">
        @if($search)
            <p class="mb-6 text-slate-500 font-bold text-sm">Menampilkan hasil pencarian untuk: <span class="text-blue-600">"{{ $search }}"</span></p>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($medicines as $med)
                <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-md hover:shadow-xl transition flex flex-col justify-between">
                    <div>
                        <span class="px-2.5 py-1 bg-blue-50 text-blue-600 text-[10px] font-black rounded-lg uppercase tracking-wider block w-fit mb-3">
                            {{ $med->kategori }}
                        </span>
                        <h3 class="text-base font-black text-slate-800 uppercase italic leading-tight mb-1">{{ $med->nama_obat }}</h3>
                        <p class="text-[11px] text-slate-400 font-bold mb-4"><i class="fas fa-store mr-1"></i> {{ $med->apotek->nama_apoteK ?? 'Apotek Utama' }}</p>
                    </div>
                    
                    <div class="border-t border-slate-50 pt-4 flex justify-between items-center">
                        <div>
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider block">Status Stok</span>
                            <span class="text-xs font-black {{ $med->jumlah > 15 ? 'text-emerald-600' : 'text-amber-500' }}">
                                {{ $med->jumlah > 15 ? 'Tersedia' : 'Terbatas' }} ({{ $med->jumlah }})
                            </span>
                        </div>
                        <div class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400">
                            <i class="fas fa-file-medical"></i>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 bg-white rounded-3xl border border-slate-100 shadow-sm">
                    <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center text-slate-400 mx-auto mb-3">
                        <i class="fas fa-box-open text-2xl"></i>
                    </div>
                    <p class="text-sm font-bold text-slate-500">Maaf, obat yang Anda cari tidak ditemukan atau stok kosong.</p>
                    @if($search)
                        <a href="{{ route('landing') }}" class="text-blue-600 text-xs font-bold hover:underline mt-2 inline-block">Lihat Semua Stok</a>
                    @endif
                </div>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $medicines->appends(['search' => $search])->links() }}
        </div>
    </main>

    <footer class="bg-white border-t border-slate-100 py-6 text-center text-slate-400 text-xs font-bold uppercase tracking-widest">
        &copy; 2026 Pharma Stock • Public Service Platform 💊
    </footer>

</body>
</html>