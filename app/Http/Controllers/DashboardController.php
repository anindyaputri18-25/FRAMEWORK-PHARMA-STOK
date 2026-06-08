<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user      = Auth::user();
        $id_apotek = $user->id_apotek;

        $query = Medicine::query();
        if ($id_apotek) {
            $query->where('id_apotek', $id_apotek);
        }

        $stok_aman    = (clone $query)->where('jumlah', '>', 15)->count();
        $stok_menipis = (clone $query)->whereBetween('jumlah', [1, 15])->count();
        $stok_habis   = (clone $query)->where('jumlah', '<=', 0)->count();

        return view('dashboard', compact('stok_aman', 'stok_menipis', 'stok_habis', 'user'));
    }

    public function kasir()
    {
        $user      = Auth::user();
        $id_apotek = $user->id_apotek;

        $query = Medicine::query();
        if ($id_apotek) {
            $query->where('id_apotek', $id_apotek);
        }

        $stok_aman    = (clone $query)->where('jumlah', '>', 15)->count();
        $stok_menipis = (clone $query)->whereBetween('jumlah', [1, 15])->count();
        $stok_habis   = (clone $query)->where('jumlah', '<=', 0)->count();

        return view('kasir_dashboard', compact('stok_aman', 'stok_menipis', 'stok_habis', 'user'));
    }

    public function pending()
    {
        return view('pending');
    }
}