<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Middleware auth melindungi halaman → tidak perlu cek manual session
    public function index()
    {
        $users = User::all(['id', 'username']);
        $totalUsers = $users->count();
        $username = Auth::user()->username;

        return view('dashboard.index', compact('users', 'totalUsers', 'username'));
    }
}
