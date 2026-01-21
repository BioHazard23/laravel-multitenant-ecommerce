<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $tenant = tenant();
        $stats = [
            'total_products' => Product::count(),
            'active_products' => Product::where('active', true)->count(),
            'inactive_products' => Product::where('active', false)->count(),
        ];

        $recent_products = Product::orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('tenant.admin.dashboard', compact('tenant', 'stats', 'recent_products'));
    }
}
