<?php

namespace App\Http\Controllers;

use App\Models\InsuranceCompany;
use App\Models\PatientInsurance;
use Illuminate\View\View;

class InsuranceController extends Controller
{
    public function index(): View
    {
        $companies = InsuranceCompany::withCount('patientInsurances')
            ->orderBy('name')
            ->paginate(15);

        $activePolicies = PatientInsurance::where('status', 'active')->count();
        $expiringPolicies = PatientInsurance::where('status', 'active')
            ->whereNotNull('expires_at')
            ->whereDate('expires_at', '<=', now()->addDays(30))
            ->count();

        return view('insurance.index', compact('companies', 'activePolicies', 'expiringPolicies'));
    }
}
