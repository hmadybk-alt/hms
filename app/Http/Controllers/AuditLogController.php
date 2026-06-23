<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;

class AuditLogController extends Controller
{
    public function index(): View
    {
        $query = Activity::with('causer');

        if (! request()->user()->isSuperAdmin()) {
            $userIds = User::forBranch(request()->user()->effectiveBranchId())->pluck('id');
            $query->where('causer_type', User::class)->whereIn('causer_id', $userIds);
        }

        $activities = $query
            ->latest()
            ->paginate(20);

        return view('audit-logs.index', compact('activities'));
    }
}
