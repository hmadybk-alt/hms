<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\StockMovement;
use Illuminate\View\View;

class PharmacyController extends Controller
{
    public function index(): View
    {
        $medicines = Medicine::with('branch')
            ->orderBy('name')
            ->paginate(15);

        $lowStockCount = Medicine::whereColumn('quantity', '<=', 'reorder_level')->count();
        $expiringSoonCount = Medicine::whereNotNull('expires_at')
            ->whereDate('expires_at', '<=', now()->addDays(30))
            ->count();
        $recentMovements = StockMovement::with(['medicine', 'patient', 'creator'])
            ->latest('moved_at')
            ->limit(8)
            ->get();

        return view('pharmacy.index', compact('medicines', 'lowStockCount', 'expiringSoonCount', 'recentMovements'));
    }
}
