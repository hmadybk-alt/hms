<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\MedicalOrder;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Visit;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $stats = [
            'todayPatients' => Patient::whereDate('created_at', today())->count(),
            'todayAppointments' => Appointment::whereDate('starts_at', today())->count(),
            'todayVisits' => Visit::whereDate('visited_at', today())->count(),
            'dailyRevenue' => Invoice::whereDate('issued_at', today())->sum('paid_amount'),
            'monthlyRevenue' => Invoice::whereMonth('issued_at', now()->month)->whereYear('issued_at', now()->year)->sum('paid_amount'),
            'unpaidInvoices' => Invoice::whereIn('status', ['unpaid', 'partial'])->count(),
            'pendingOrders' => MedicalOrder::whereIn('status', ['requested', 'in_progress'])->count(),
            'lowStockMedicines' => Medicine::whereColumn('quantity', '<=', 'reorder_level')->count(),
        ];

        return view('reports.index', compact('stats'));
    }
}
