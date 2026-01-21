<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Controller;
use App\Models\CentralAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CentralAdminController extends Controller
{
    public function index()
    {
        $admins = CentralAdmin::orderBy('created_at', 'desc')->get();
        return view('central.admins.index', compact('admins'));
    }

    public function create()
    {
        return view('central.admins.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:central_admins,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        CentralAdmin::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('central.admins.index')
            ->with('success', 'Administrador central creado exitosamente.');
    }

    public function edit(CentralAdmin $admin)
    {
        return view('central.admins.edit', compact('admin'));
    }

    public function update(Request $request, CentralAdmin $admin)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:central_admins,email,' . $admin->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $admin->name = $validated['name'];
        $admin->email = $validated['email'];

        if (!empty($validated['password'])) {
            $admin->password = Hash::make($validated['password']);
        }

        $admin->save();

        return redirect()->route('central.admins.index')
            ->with('success', 'Administrador central actualizado exitosamente.');
    }

    public function destroy(CentralAdmin $admin)
    {
        $admin->delete();
        return redirect()->route('central.admins.index')
            ->with('success', 'Administrador central eliminado exitosamente.');
    }
}
