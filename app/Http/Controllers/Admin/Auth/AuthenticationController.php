<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin\Auth\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Exception;

class AuthenticationController extends Controller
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
            // // Valida os dados do formulário
            $request->validate([
                'email' => 'required|email',
                'password' => 'required|min:8',
            ]);

            // $credentials = $request->only('email', 'password');

            $credentials = [
                'email' => $request->email,        // Campo "email" do banco
                'password' => $request->password, // Campo "password" em texto puro
            ];


            $admin = Admin::getAdminByEmail($request->email);

            if(!$admin) throw new Exception('Email não existente');
            if(!Hash::check($request->password, $admin->password))throw new Exception('Senha incorreta');

            // dd($credentials);

            // if (Auth::guard('admins')->check()) {
            //     throw new Exception('Usuário autenticado no guard admins!');
            // }else{
            //     throw new Exception('Usuário nn autenticado no guard admins!');
            // }

            if (Auth::guard('admins')->attempt($credentials)) {
                // Redireciona para o painel administrativo
                // throw new Exception('foi');
                return redirect()->route('admin.dashboard');
            }

            throw new Exception('não foi');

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

        return redirect()->route('admin.login');
    }
}
