<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function profile()
    {
        $admin = Auth::user() ?? (object) [
            'id' => 1,
            'name' => 'Admin User',
            'email' => 'admin@awati.com',
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ];
        return view('admin.profile', ['admin' => $admin]);
    }

    public function products()
    {
        return view('admin.products');
    }

    public function users()
    {
        return view('admin.users');
    }

    public function orders()
    {
        return view('admin.orders');
    }
}