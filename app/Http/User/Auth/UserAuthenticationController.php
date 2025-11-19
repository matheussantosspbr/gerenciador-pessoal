<?php

namespace App\Http\Controllers\User\Auth;

use App\Http\Controllers\Controller;
use App\Mail\ConfirmationNewUser;
use App\Models\Admin\Admin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Exception;
use Illuminate\Support\Facades\Mail;

class UserAuthenticationController extends Controller
{

    public function register(Request $request)
    {
        try {

            // $request->validate([
            //     'name' => 'required|string|max:255',
            //     'email' => 'required|email|unique:users',
            //     'document' => 'required|string|max:14|unique:users',
            //     'account_type' => 'required',
            //     'usage_type' => 'required',
            //     'password' => 'required|string|min:8',
            //     'password_confirmation' => 'required|same:password',
            // ], [
            //     'name.required' => 'O campo nome é obrigatório',
            //     'email.required' => 'O campo email é obrigatório',
            //     'email.email' => 'O campo email deve ser um email válido',
            //     'email.unique' => 'O email informado já está em uso',
            //     'account_type' => 'O campo tipo de conta é obrigatório',
            //     'document.required' => 'O campo documento é obrigatório',
            //     'document.unique' => 'O documento informado já está em uso',
            //     'usage_type.required' => 'O campo tipo de uso é obrigatório',
            //     'password.required' => 'O campo senha é obrigatório',
            //     'password.min' => 'O campo senha deve ter no mínimo 8 caracteres',
            // ]);
    
            // User::create([
            //     'name' => $request->name,
            //     'email' => $request->email,
            //     'document' => $request->document,
            //     'account_type' => $request->account_type,
            //     'usage_type' => $request->usage_type,
            //     'phone' => '',
            //     'subscription_id' => 1,
            //     'password' => Hash::make($request->password),
            // ]);

            Mail::to($request->email)->send(new ConfirmationNewUser([
                'nome' => $request->name,
                'email' => $request->email,
            ]));
        } catch (\Exception $e) {
            Log::info($e->getMessage());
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
        Auth::guard('admins')->logout();
 
        session()->invalidate();
    
        session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
