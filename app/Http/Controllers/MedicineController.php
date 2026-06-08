<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicineController extends Controller
{
    public function index(Request $request)
    {
        $user      = Auth::user();
        $id_apotek = $user->id_apotek;
        $search    = $request->input('search');
        $kategori  = $request->input('kategori');

        $query = Medicine::query();

        if ($id_apotek) {
            $query->where('id_apotek', $id_apotek);
        }
        if ($search) {
            $query->where('nama_obat', 'like', "%$search%");
        }
        if ($kategori) {
            $query->where('kategori', $kategori);
        }

        $medicines = $query->orderBy('nama_obat')->paginate(15);

        return view('medicines.index', compact('medicines', 'search', 'kategori', 'user'));
    }

    public function create()
    {
        return view('medicines.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_obat'    => 'required|string|max:255',
            'kategori'     => 'required|in:Obat Bebas,Obat Bebas Terbatas,Obat Keras,Obat Tradisional',
            'jumlah'       => 'required|integer|min:0',
            'expired_date' => 'required|date',
            'supplier'     => 'nullable|string|max:255',
            'wa_supplier'  => 'nullable|string|max:20',
        ], [
            'nama_obat.required'    => 'Nama obat wajib diisi.',
            'kategori.required'     => 'Kategori wajib dipilih.',
            'jumlah.required'       => 'Jumlah stok wajib diisi.',
            'jumlah.integer'        => 'Jumlah harus berupa angka.',
            'expired_date.required' => 'Tanggal kadaluarsa wajib diisi.',
        ]);

        $user = Auth::user();

        Medicine::create([
            'id_apotek'    => $user->id_apotek,
            'nama_obat'    => $request->nama_obat,
            'kategori'     => $request->kategori,
            'jumlah'       => $request->jumlah,
            'expired_date' => $request->expired_date,
            'supplier'     => $request->supplier,
            'wa_supplier'  => $request->wa_supplier,
        ]);

        return redirect()->route('medicines.index')
            ->with('success', 'Obat berhasil ditambahkan!');
    }

    public function edit(Medicine $medicine)
    {
        return view('medicines.edit', compact('medicine'));
    }

    public function update(Request $request, Medicine $medicine)
    {
        $request->validate([
            'nama_obat'    => 'required|string|max:255',
            'kategori'     => 'required|in:Obat Bebas,Obat Bebas Terbatas,Obat Keras,Obat Tradisional',
            'jumlah'       => 'required|integer|min:0',
            'expired_date' => 'required|date',
            'supplier'     => 'nullable|string|max:255',
            'wa_supplier'  => 'nullable|string|max:20',
        ]);

        $medicine->update($request->only([
            'nama_obat', 'kategori', 'jumlah',
            'expired_date', 'supplier', 'wa_supplier',
        ]));

        return redirect()->route('medicines.index')
            ->with('success', 'Data obat berhasil diperbarui!');
    }

    public function destroy(Medicine $medicine)
    {
        $medicine->delete();
        return redirect()->route('medicines.index')
            ->with('success', 'Obat berhasil dihapus!');
    }
}