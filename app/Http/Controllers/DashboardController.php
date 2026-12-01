<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'total' => Buku::count(),
            'stok' => (int) Buku::sum('stok'),
            'habis' => Buku::where('stok', 0)->count(),
        ]);
    }
}
