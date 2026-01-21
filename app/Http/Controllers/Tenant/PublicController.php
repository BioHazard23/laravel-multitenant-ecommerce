<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\Product;
use Illuminate\Support\Facades\Cache;

class PublicController extends Controller
{
    public function index()
    {
        $products = Product::active()->orderBy('created_at', 'desc')->get();
        $tenant = tenant();

        return view('tenant.public.catalog', compact('products', 'tenant'));
    }

    public function show(Product $product)
    {
        $tenant = tenant();
        return view('tenant.public.product', compact('product', 'tenant'));
    }
}
