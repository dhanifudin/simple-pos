<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = Auth::user();

        $todayTotal = Transaction::whereDate('created_at', today())
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->sum('total');

        $todayCount = Transaction::whereDate('created_at', today())
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->count();

        $lowStock = Product::where('stock', '<', 10)->orderBy('stock')->limit(5)->get();

        return view('dashboard', compact('todayTotal', 'todayCount', 'lowStock'));
    }
}
