<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\CentralAdmin;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_tenants' => Tenant::count(),
            'active_tenants' => Tenant::where('status', 'active')->count(),
            'inactive_tenants' => Tenant::where('status', 'inactive')->count(),
            'total_admins' => CentralAdmin::count(),
        ];

        $recent_tenants = Tenant::with('domains')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('central.dashboard', compact('stats', 'recent_tenants'));
    }
}
