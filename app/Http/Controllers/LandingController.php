<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $medicines = Medicine::with('apotek')
            ->where('jumlah', '>', 0)
            ->when($search, function ($query, $search) {
                $query->where('nama_obat', 'like', "%$search%");
            })
            ->orderBy('nama_obat')
            ->paginate(12);

        return view('landing', compact('medicines', 'search'));
    }
}