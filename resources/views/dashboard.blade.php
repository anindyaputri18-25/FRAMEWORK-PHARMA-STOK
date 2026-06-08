@extends('layouts.app')

@section('title', 'Dashboard - Pharma Stock')

@section('content')

<header class="flex justify-between items-center mb-10">
    <div>
        <p class="text-blue-600 font-extrabold text-[9px] uppercase tracking-[0.3em] mb-1">
            {{ $user->apotek->nama_apotek ?? 'Pharma Stock' }}
        </p>
        <h1 class="text-2xl font-black text-slate-900 uppercase tracking-tighter leading-none">
            Ringkasan <span class="text-blue-600 italic">Farmasi.</span>
        </h1>
    </div>
    <div class="flex items-center gap-3 bg-white p-1.5 rounded-full border border-slate-100
                smooth-shadow">
        <div class="flex flex-col items-end px-3">
            <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest">
                {{ $user->role }}
            </p>
            <p class="text-xs font-black text-slate-800">{{ $user->username }}</p>
        </div>
        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center
                    text-white font-black text-sm border-2 border-white shadow-inner">
            {{ strtoupper(substr($user->username, 0, 1)) }}
        </div>
    </div>
</header>

{{-- HERO --}}
<div style="background:linear-gradient(135deg,#1d4ed8 0%,#4338ca 50%,#0f172a 100%)"
     class="relative overflow-hidden p-10 md:p-12 rounded-[3rem] text-white mb-10 smooth-shadow">
    <div class="relative z-10">
        <span class="bg-white/20 border border-white/20 text-[9px] px-4 py-1.5 rounded-full
                     font-black uppercase tracking-widest mb-4 inline-block backdrop-blur">
            ✅ Sistem Aktif — Laravel MVC
        </span>
        <h2 class="text-3xl md:text-4xl font-black italic mb-3 tracking-tight">
            Halo, {{ $user->username }}! 👋
        </h2>
        <p class="text-blue-100 text-sm font-medium max-w-lg opacity-90">
            Kelola stok obat dengan presisi tinggi dan analisis data real-time.
        </p>
    </div>
    <i class="fas fa-laptop-medical absolute -right-10 -bottom-10 text-[15rem] opacity-10 rotate-12"></i>
</div>

{{-- STAT CARDS --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
    @foreach([
        ['val' => $stok_aman,    'label' => 'Stok Aman',    'icon' => 'fa-check-circle',       'color' => 'emerald'],
        ['val' => $stok_menipis, 'label' => 'Stok Menipis', 'icon' => 'fa-hourglass-half',      'color' => 'amber'],
        ['val' => $stok_habis,   'label' => 'Out of Stock',  'icon' => 'fa-exclamation-triangle','color' => 'rose'],
    ] as $s)
    <div class="bg-white p-8 rounded-[2.5rem] smooth-shadow border border-slate-50
                flex flex-col items-center text-center">
        <div class="w-16 h-16 bg-{{ $s['color'] }}-50 text-{{ $s['color'] }}-500 rounded-2xl
                    flex items-center justify-center mb-4">
            <i class="fas {{ $s['icon'] }} text-2xl"></i>
        </div>
        <h4 class="text-4xl font-black text-slate-800 mb-1">{{ $s['val'] }}</h4>
        <p class="text-slate-400 font-bold text-[10px] uppercase tracking-widest">
            {{ $s['label'] }}
        </p>
    </div>
    @endforeach
</div>

{{-- QUICK ACCESS --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <a href="{{ route('medicines.index') }}"
       class="flex items-center justify-between bg-white p-7 rounded-[2rem] smooth-shadow
              border border-slate-50 hover:border-blue-400 group">
        <div class="flex items-center gap-5">
            <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center
                        justify-center group-hover:bg-blue-600 group-hover:text-white">
                <i class="fas fa-box-open text-xl"></i>
            </div>
            <div>
                <h5 class="font-black text-slate-800 uppercase text-xs tracking-wide">Inventaris</h5>
                <p class="text-[10px] text-slate-400 font-medium">Manajemen data obat.</p>
            </div>
        </div>
        <i class="fas fa-chevron-right text-slate-200 group-hover:text-blue-500 group-hover:translate-x-1"></i>
    </a>
</div>

@endsection