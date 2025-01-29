<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Exibe o formulário de login.
     */
    public function index()
    {
        return view('admin.dashboard'); // Certifique-se de criar a view correspondente
    }
}
