<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\TenantAdmin;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        $tenant = tenant();
        return view('tenant.auth.login', compact('tenant'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Verificar en la tabla central de tenant_admins
        $tenantAdmin = TenantAdmin::where('tenant_id', tenant('id'))
            ->where('email', $credentials['email'])
            ->first();

        if ($tenantAdmin && \Hash::check($credentials['password'], $tenantAdmin->password)) {
            // Crear o actualizar usuario en la BD del tenant
            $user = User::updateOrCreate(
                ['email' => $credentials['email']],
                [
                    'name' => $tenantAdmin->name,
                    'password' => $tenantAdmin->password,
                ]
            );

            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            return redirect()->intended(route('tenant.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('tenant.home');
    }
}
