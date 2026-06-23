<?php

namespace App\Http\Controllers;

use App\Models\MedicalOrder;
use Illuminate\View\View;

class MedicalOrderController extends Controller
{
    public function index(): View
    {
        $orders = MedicalOrder::with(['patient', 'doctor', 'branch'])
            ->latest('requested_at')
            ->paginate(15);

        $pendingCount = MedicalOrder::whereIn('status', ['requested', 'in_progress'])->count();
        $completedCount = MedicalOrder::whereIn('status', ['completed', 'approved'])->count();

        return view('medical-orders.index', compact('orders', 'pendingCount', 'completedCount'));
    }
}
