<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // Halaman Login
    public function login()
    {
        return view('login');
    }

    // Proses Login (redirect ke dashboard dengan username)
    public function doLogin(Request $request)
    {
        $username = $request->input('username');
        return redirect()->route('dashboard', ['username' => $username]);
    }

    // Halaman Dashboard
    public function dashboard(Request $request)
    {
        $username = $request->query('username');
        return view('dashboard', compact('username'));
    }

    // Halaman Pengelolaan (data dummy)
    public function pengelolaan()
    {
        $data = [
            ['nama' => 'John Doe', 'email' => 'johndoe@example.com'],
            ['nama' => 'Jane Doe', 'email' => 'janedoe@example.com'],
            ['nama' => 'Michael Smith', 'email' => 'michael@example.com'],
        ];

        return view('pengelolaan', compact('data'));
    }

    // Halaman Profile
    public function profile(Request $request)
    {
        $username = $request->query('username');
        return view('profile', compact('username'));
    }
}
