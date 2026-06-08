@extends('layouts.app')

@section('title', 'Tambah Obat - Pharma Stock')

@section('content')

<header class="flex justify-between items-center mb-8">
    <div>
        <p class="text-blue-600 font-extrabold text-[9px] uppercase tracking-[0.3em] mb-1">
            Inventory Management
        </p>
        <h1 class="text-2xl font-black text-slate-900 uppercase tracking-tighter leading-none italic">
            Tambah <span class="text-blue-600">Obat Baru.</span>
        </h1>
    </div>
    <a href="{{ route('medicines.index') }}"
       class="flex items-center gap-2 text-slate-500 font-black text-[10px] uppercase
              tracking-widest hover:text-blue-600 transition bg-white px-5 py-2.5
              rounded-full smooth-shadow border border-slate-100">
        <i class="fas fa-arrow-left text-xs"></i> Kembali
    </a>
</header>

<div class="bg-white rounded-[2.5rem] smooth-shadow border border-slate-50 p-10 max-w-3xl">

    @if($errors->any())
    <div class="mb-6 p-4 bg-rose-50 text-rose-700 border border-rose-100 rounded-2xl
                text-xs font-bold">
        <i class="fas fa-exclamation-circle mr-1"></i>
        <ul class="list-disc list-inside mt-1 space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('medicines.store') }}" class="space-y-5">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div class="md:col-span-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">
                    Nama Obat *
                </label>
                <input type="text" name="nama_obat" value="{{ old('nama_obat') }}" required
                       class="w-full p-4 bg-slate-50 border border-slate-100 rounded-2xl
                              outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white
                              transition text-sm font-bold
                              @error('nama_obat') border-red-300 @enderror">
                @error('nama_obat')
                <p class="text-red-500 text-[10px] font-bold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">
                    Kategori *
                </label>
                <select name="kategori" required
                        class="w-full p-4 bg-slate-50 border border-slate-100 rounded-2xl
                               outline-none focus:ring-2 focus:ring-blue-500 transition
                               text-sm font-bold @error('kategori') border-red-300 @enderror">
                    @foreach(['Obat Bebas','Obat Bebas Terbatas','Obat Keras','Obat Tradisional'] as $k)
                    <option value="{{ $k }}" {{ old('kategori') === $k ? 'selected' : '' }}>{{ $k }}</option>
                    @endforeach
                </select>
                @error('kategori')
                <p class="text-red-500 text-[10px] font-bold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">
                    Jumlah Stok *
                </label>
                <input type="number" name="jumlah" value="{{ old('jumlah', 0) }}" required min="0"
                       class="w-full p-4 bg-slate-50 border border-slate-100 rounded-2xl
                              outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white
                              transition text-sm font-bold
                              @error('jumlah') border-red-300 @enderror">
                @error('jumlah')
                <p class="text-red-500 text-[10px] font-bold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">
                    Tanggal Kadaluarsa *
                </label>
                <input type="date" name="expired_date" value="{{ old('expired_date') }}" required
                       class="w-full p-4 bg-slate-50 border border-slate-100 rounded-2xl
                              outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white
                              transition text-sm font-bold
                              @error('expired_date') border-red-300 @enderror">
                @error('expired_date')
                <p class="text-red-500 text-[10px] font-bold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">
                    Nama Supplier
                </label>
                <input type="text" name="supplier" value="{{ old('supplier') }}"
                       placeholder="PT Kimia Farma"
                       class="w-full p-4 bg-slate-50 border border-slate-100 rounded-2xl
                              outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white
                              transition text-sm font-bold">
            </div>

            <div>
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">
                    WhatsApp Supplier (628xxx)
                </label>
                <input type="text" name="wa_supplier" value="{{ old('wa_supplier') }}"
                       placeholder="6281234567890"
                       class="w-full p-4 bg-slate-50 border border-slate-100 rounded-2xl
                              outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white
                              transition text-sm font-bold">
            </div>

        </div>

        <div class="flex items-center gap-4 pt-4 border-t border-slate-50">
            <a href="{{ route('medicines.index') }}"
               class="flex-1 text-center py-4 text-slate-400 font-bold hover:text-slate-600
                      transition uppercase text-[10px] tracking-widest rounded-2xl hover:bg-slate-50">
                <i class="fas fa-arrow-left mr-1"></i> Batal
            </a>
            <button type="submit"
                class="flex-1 bg-slate-900 text-white py-4 rounded-2xl font-black
                       shadow-lg shadow-slate-200 hover:bg-blue-600 active:scale-95
                       transition uppercase text-[10px] tracking-widest">
                Simpan Obat <i class="fas fa-check-circle ml-1"></i>
            </button>
        </div>
    </form>
</div>

@endsection