<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin\Auth\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Exception;

class AdminAuthenticationController extends Controller
{
    /**
     * Exibe o formulário de login.
     */
    public function index()
    {
        return view('admin.auth.login'); // Certifique-se de criar a view correspondente
    }

    /**
     * Processa a autenticação do usuário.
     */
    public function login(Request $request)
    {
        try {
            $credentials = $request->validate([
                'email' => 'required|email',
                'password' => 'required|min:8',
            ]);

            $remember = $request->filled('remember');            

            if (Auth::guard('admins')->attempt($credentials, $remember)) {
                $request->session()->regenerate();
                // dd($request->session()->regenerate());
                return redirect()->intended(route('admin.dashboard'));
            }

            throw new Exception('Credenciais Invalidas');

        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => $e->getMessage(),
            ])->withInput();
        }
    }

    /**
     * Faz logout do usuário.
     */
    public function logout()
    {
        Auth::logout();
 
        // $request->session()->invalidate();
    
        // $request->session()->regenerateToken();
    
        return redirect('/');

        return redirect()->route('admin.login');
    }
}
