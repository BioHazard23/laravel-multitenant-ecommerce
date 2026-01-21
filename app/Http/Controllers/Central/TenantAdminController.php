<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\TenantAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TenantAdminController extends Controller
{
    public function index(Tenant $tenant)
    {
        $admins = $tenant->admins()->orderBy('created_at', 'desc')->get();
        return view('central.tenant-admins.index', compact('tenant', 'admins'));
    }

    public function create(Tenant $tenant)
    {
        return view('central.tenant-admins.create', compact('tenant'));
    }

    public function store(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Verificar que el email no exista para este tenant
        $exists = TenantAdmin::where('tenant_id', $tenant->id)
            ->where('email', $validated['email'])
            ->exists();

        if ($exists) {
            return back()->withErrors(['email' => 'Este email ya está registrado para este tenant.']);
        }

        TenantAdmin::create([
            'tenant_id' => $tenant->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('central.tenants.admins.index', $tenant)
            ->with('success', 'Administrador del tenant creado exitosamente.');
    }

    public function edit(Tenant $tenant, TenantAdmin $admin)
    {
        return view('central.tenant-admins.edit', compact('tenant', 'admin'));
    }

    public function update(Request $request, Tenant $tenant, TenantAdmin $admin)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Verificar que el email no exista para este tenant (excluyendo el actual)
        $exists = TenantAdmin::where('tenant_id', $tenant->id)
            ->where('email', $validated['email'])
            ->where('id', '!=', $admin->id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['email' => 'Este email ya está registrado para este tenant.']);
        }

        $admin->name = $validated['name'];
        $admin->email = $validated['email'];

        if (!empty($validated['password'])) {
            $admin->password = Hash::make($validated['password']);
        }

        $admin->save();

        return redirect()->route('central.tenants.admins.index', $tenant)
            ->with('success', 'Administrador del tenant actualizado exitosamente.');
    }

    public function destroy(Tenant $tenant, TenantAdmin $admin)
    {
        $admin->delete();
        return redirect()->route('central.tenants.admins.index', $tenant)
            ->with('success', 'Administrador del tenant eliminado exitosamente.');
    }
}
