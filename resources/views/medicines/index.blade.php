@extends('layouts.app')

@section('title', 'Stok Obat - Pharma Stock')

@section('content')

<header class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-6">
    <div>
        <p class="text-blue-600 font-extrabold text-[9px] uppercase tracking-[0.3em] mb-1">
            Inventory Management
        </p>
        <h1 class="text-2xl font-black text-slate-900 uppercase tracking-tighter leading-none italic">
            Stok <span class="text-blue-600">Obat.</span>
        </h1>
    </div>
    @if(in_array(Auth::user()->role, ['Admin', 'Manager Gudang', 'Apoteker']))
    <a href="{{ route('medicines.create') }}"
       class="bg-slate-900 text-white px-6 py-3 rounded-full font-black text-[10px] uppercase
              tracking-widest hover:bg-blue-600 shadow-xl transition flex items-center gap-2">
        <i class="fas fa-plus"></i> Tambah Obat
    </a>
    @endif
</header>

{{-- FILTER --}}
<form method="GET" class="bg-white rounded-[2rem] smooth-shadow border border-slate-50 p-6 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
        <div>
            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">
                Cari Nama Obat
            </label>
            <input type="text" name="search" value="{{ $search }}"
                   placeholder="Ketik nama obat..."
                   class="w-full p-3 bg-slate-50 border border-slate-100 rounded-xl text-xs font-bold
                          outline-none focus:ring-2 focus:ring-blue-500 transition">
        </div>
        <div>
            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">
                Kategori
            </label>
            <select name="kategori"
                    class="w-full p-3 bg-slate-50 border border-slate-100 rounded-xl text-xs font-bold
                           outline-none focus:ring-2 focus:ring-blue-500 transition">
                <option value="">Semua Kategori</option>
                @foreach(['Obat Bebas','Obat Bebas Terbatas','Obat Keras','Obat Tradisional'] as $k)
                <option value="{{ $k }}" {{ $kategori === $k ? 'selected' : '' }}>{{ $k }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit"
                class="flex-1 bg-slate-900 text-white p-3 rounded-xl text-[9px] font-black
                       hover:bg-blue-600 transition shadow-lg uppercase tracking-widest">
                <i class="fas fa-filter mr-1"></i> Filter
            </button>
            <a href="{{ route('medicines.index') }}"
               class="flex-1 bg-slate-100 text-slate-500 p-3 rounded-xl text-[9px] font-black
                      hover:bg-slate-200 transition text-center flex items-center justify-center
                      uppercase tracking-widest">
                Reset
            </a>
        </div>
    </div>
</form>

{{-- TABEL --}}
<div class="bg-white rounded-[2.5rem] smooth-shadow border border-slate-50 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50/50 border-b border-slate-100">
                <tr>
                    <th class="p-5 text-[9px] font-black text-slate-400 uppercase tracking-widest">Nama Obat</th>
                    <th class="p-5 text-[9px] font-black text-slate-400 uppercase tracking-widest">Kategori</th>
                    <th class="p-5 text-[9px] font-black text-slate-400 uppercase tracking-widest text-center">Stok</th>
                    <th class="p-5 text-[9px] font-black text-slate-400 uppercase tracking-widest text-center">Status</th>
                    <th class="p-5 text-[9px] font-black text-slate-400 uppercase tracking-widest text-center">Expired</th>
                    <th class="p-5 text-[9px] font-black text-slate-400 uppercase tracking-widest text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($medicines as $med)
                @php
                    if ($med->jumlah <= 0)      { $badge = 'bg-rose-50 text-rose-600';     $label = 'Habis'; }
                    elseif ($med->jumlah <= 15) { $badge = 'bg-amber-50 text-amber-600';   $label = 'Menipis'; }
                    else                        { $badge = 'bg-emerald-50 text-emerald-600'; $label = 'Aman'; }
                @endphp
                <tr class="hover:bg-blue-50/20 transition-colors">
                    <td class="p-5">
                        <div class="font-black text-slate-800 text-xs uppercase italic">
                            {{ $med->nama_obat }}
                        </div>
                        @if($med->supplier)
                        <div class="text-[9px] text-slate-400 font-bold mt-0.5">
                            {{ $med->supplier }}
                        </div>
                        @endif
                    </td>
                    <td class="p-5">
                        <span class="px-2 py-1 bg-blue-50 text-blue-600 text-[9px] font-black
                                     rounded-lg uppercase tracking-tighter">
                            {{ $med->kategori }}
                        </span>
                    </td>
                    <td class="p-5 text-center font-black text-slate-800 text-sm">
                        {{ $med->jumlah }}
                    </td>
                    <td class="p-5 text-center">
                        <span class="px-3 py-1 {{ $badge }} text-[9px] font-black rounded-full uppercase">
                            {{ $label }}
                        </span>
                    </td>
                    <td class="p-5 text-center text-[10px] font-bold text-slate-500">
                        {{ $med->expired_date
                            ? \Carbon\Carbon::parse($med->expired_date)->format('d M Y')
                            : '—' }}
                    </td>
                    <td class="p-5 text-center">
                        <div class="flex items-center justify-center gap-2">
                            @if(in_array(Auth::user()->role, ['Admin','Manager Gudang','Apoteker']))
                            <a href="{{ route('medicines.edit', $med->id) }}"
                               class="w-8 h-8 bg-blue-50 text-blue-500 hover:bg-blue-500
                                      hover:text-white rounded-xl flex items-center justify-center
                                      transition">
                                <i class="fas fa-edit text-[10px]"></i>
                            </a>
                            @endif
                            @if(Auth::user()->role === 'Admin')
                            <form method="POST" action="{{ route('medicines.destroy', $med->id) }}"
                                  onsubmit="return confirm('Hapus obat {{ addslashes($med->nama_obat) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-8 h-8 bg-rose-50 text-rose-500 hover:bg-rose-500
                                           hover:text-white rounded-xl flex items-center justify-center
                                           transition">
                                    <i class="fas fa-trash text-[10px]"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-16 text-center text-slate-400 font-bold
                                           uppercase tracking-widest text-[10px] italic">
                        Belum ada data obat.
                        @if(in_array(Auth::user()->role, ['Admin','Manager Gudang','Apoteker']))
                            <a href="{{ route('medicines.create') }}" class="text-blue-500 underline ml-1">
                                Tambah sekarang.
                            </a>
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- PAGINATION --}}
<div class="mt-6">
    {{ $medicines->appends(request()->query())->links() }}
</div>

@endsection