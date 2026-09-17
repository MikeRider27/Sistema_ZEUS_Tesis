<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'usu_nick' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $usuario = Usuario::where('usu_nick', $credentials['usu_nick'])->first();

        if (! $usuario || ! $this->passwordValida($usuario, $credentials['password'])) {
            return back()
                ->withInput($request->only('usu_nick'))
                ->withErrors(['usu_nick' => 'Usuario o contraseña incorrecta.']);
        }

        if ($usuario->id_estado !== 1) {
            return back()
                ->withInput($request->only('usu_nick'))
                ->withErrors(['usu_nick' => 'El usuario se encuentra inactivo.']);
        }

        // Legacy accounts are stored as a bare MD5 hash; once we've verified
        // the password we upgrade it to bcrypt so this only ever happens once.
        if ($usuario->isLegacyPasswordHash()) {
            $usuario->usu_clave = Hash::make($credentials['password']);
            $usuario->save();
        }

        Auth::login($usuario, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function passwordValida(Usuario $usuario, string $password): bool
    {
        if ($usuario->isLegacyPasswordHash()) {
            return hash_equals($usuario->usu_clave, md5($password));
        }

        return Hash::check($password, $usuario->usu_clave);
    }
}
