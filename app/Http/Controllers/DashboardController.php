<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\MedicalOrder;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Visit;

class DashboardController extends Controller
{
    public function main()
    {
        $todayAppointments = Appointment::whereDate('starts_at', today());

        $stats = [
            'patients' => Patient::count(),
            'doctors' => Doctor::active()->count(),
            'todayAppointments' => (clone $todayAppointments)->count(),
            'todayBookingRevenue' => (clone $todayAppointments)->sum('paid_amount'),
            'todayBookingBalance' => (clone $todayAppointments)->sum('booking_fee') - (clone $todayAppointments)->sum('paid_amount'),
            'openBalance' => Invoice::whereIn('status', ['unpaid', 'partial'])->sum('total') - Invoice::whereIn('status', ['unpaid', 'partial'])->sum('paid_amount'),
            'pendingMedicalOrders' => MedicalOrder::whereIn('status', ['requested', 'in_progress'])->count(),
            'lowStockMedicines' => Medicine::whereColumn('quantity', '<=', 'reorder_level')->count(),
            'expiringMedicines' => Medicine::whereNotNull('expires_at')->whereDate('expires_at', '<=', now()->addDays(30))->count(),
        ];

        $appointments = Appointment::with(['patient', 'doctor', 'branch'])
            ->whereDate('starts_at', today())
            ->orderBy('starts_at')
            ->limit(8)
            ->get();

        $recentVisits = Visit::with(['patient', 'doctor'])
            ->latest('visited_at')
            ->limit(6)
            ->get();

        return view('dashboard.main', compact('stats', 'appointments', 'recentVisits'));
    }
}
