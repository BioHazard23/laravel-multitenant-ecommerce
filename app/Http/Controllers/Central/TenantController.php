<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::with('domains')->orderBy('created_at', 'desc')->get();
        return view('central.tenants.index', compact('tenants'));
    }

    public function create()
    {
        return view('central.tenants.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'domain' => 'required|string|max:255|unique:domains,domain',
            'business_type' => 'required|string|max:255',
            'other_business_type' => 'required_if:business_type,Otro|nullable|string|max:255',
            'banner_color' => 'nullable|string|max:7',
        ]);

        // Si seleccionó "Otro", usar el valor personalizado
        if ($validated['business_type'] === 'Otro') {
            $validated['business_type'] = $validated['other_business_type'];
        }

        $tenant = Tenant::create([
            'id' => Str::slug($validated['name']),
            'name' => $validated['name'],
            'business_type' => $validated['business_type'],
            'status' => 'active',
            'banner_color' => $validated['banner_color'] ?? '#3B82F6',
        ]);

        $tenant->domains()->create(['domain' => $validated['domain']]);

        return redirect()->route('central.tenants.index')
            ->with('success', 'Tenant creado exitosamente.');
    }

    public function show(Tenant $tenant)
    {
        $tenant->load(['domains', 'admins']);
        return view('central.tenants.show', compact('tenant'));
    }

    public function edit(Tenant $tenant)
    {
        return view('central.tenants.edit', compact('tenant'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'business_type' => 'required|string|max:255',
            'other_business_type' => 'required_if:business_type,Otro|nullable|string|max:255',
            'banner_color' => 'nullable|string|max:7',
        ]);

        // Si seleccionó "Otro", usar el valor personalizado
        if ($validated['business_type'] === 'Otro') {
            $validated['business_type'] = $validated['other_business_type'];
        }

        $tenant->update($validated);

        return redirect()->route('central.tenants.index')
            ->with('success', 'Tenant actualizado exitosamente.');
    }

    public function destroy(Tenant $tenant)
    {
        $tenant->delete();
        return redirect()->route('central.tenants.index')
            ->with('success', 'Tenant eliminado exitosamente.');
    }

    public function toggleStatus(Tenant $tenant)
    {
        $tenant->update([
            'status' => $tenant->status === 'active' ? 'inactive' : 'active'
        ]);

        $message = $tenant->status === 'active'
            ? 'Tenant activado exitosamente.'
            : 'Tenant desactivado exitosamente.';

        return redirect()->route('central.tenants.index')
            ->with('success', $message);
    }
}
