<?php

namespace App\Http\Controllers;

use App\Models\RiceStock;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRice = RiceStock::count();
        $totalQuantity = RiceStock::sum('quantity');
        $totalValue = RiceStock::sum(DB::raw('quantity * price'));

        return view('dashboard', compact(
            'totalRice',
            'totalQuantity',
            'totalValue'
        ));
    }
}