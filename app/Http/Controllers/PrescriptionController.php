<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use Illuminate\View\View;

class PrescriptionController extends Controller
{
    public function index(): View
    {
        $prescriptions = Prescription::with(['patient', 'doctor', 'items'])
            ->latest('prescribed_at')
            ->paginate(15);

        return view('prescriptions.index', compact('prescriptions'));
    }
}
