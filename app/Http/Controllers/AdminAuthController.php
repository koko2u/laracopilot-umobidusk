<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AdminAuthController extends Controller
{
    // Static admin credentials
    private $adminCredentials = [
        [
            'email' => 'admin@business.com',
            'password' => 'admin123',
            'name' => 'System Administrator',
            'role' => 'admin'
        ],
        [
            'email' => 'manager@business.com',
            'password' => 'manager123',
            'name' => 'Manager',
            'role' => 'manager'
        ],
        [
            'email' => 'supervisor@business.com',
            'password' => 'supervisor123',
            'name' => 'Supervisor',
            'role' => 'supervisor'
        ]
    ];

    public function showLogin()
    {
        // If already logged in, redirect to dashboard
        if (Session::has('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        // Validate credentials
        foreach ($this->adminCredentials as $admin) {
            if ($admin['email'] === $email && $admin['password'] === $password) {
                // Set session
                Session::put('admin_logged_in', true);
                Session::put('admin_user', $admin);
                
                return redirect()->route('admin.dashboard')->with('success', 'Login berhasil!');
            }
        }

        return back()->withErrors(['login' => 'Email atau password salah!'])->withInput();
    }

    public function logout()
    {
        Session::forget('admin_logged_in');
        Session::forget('admin_user');
        Session::flush();
        
        return redirect()->route('admin.login')->with('success', 'Logout berhasil!');
    }

    // Check if admin is authenticated
    public static function isAuthenticated()
    {
        return Session::has('admin_logged_in') && Session::get('admin_logged_in') === true;
    }
}