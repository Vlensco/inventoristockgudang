<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\userModel;

class LoginController extends Controller
{
    public function prosesLogin(Request $request)
    {
        $username = request('username');
        $password = request('password');
        // dd($username);

        $user = userModel::where('username', $username)->where('password', md5($password))->first();
        
        if ($user) {
            session()->put('username', $username);
            session()->put('password', $password);
            session()->put('nama', $user->nama);
            session()->put('role', $user->role);
            session()->put('email', $user->email);
            session()->flash('icon', 'success');
            session()->flash('title', 'Berhasil');
            session()->flash('message', 'Selamat Datang ' . $user->nama);

            return redirect('/');
        } else {
            session()->flash('icon', 'error');
            session()->flash('title', 'Gagal');
            session()->flash('message', 'Username atau password salah');

            return redirect('/login');
        }
    }
}
