<?php

namespace App\Http\Controllers;

use App\Models\userModel;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function user()
    {
        $user = userModel::all();

        $data = [
            'user' => $user
        ];
        
        return view('user', $data);
    }   

    public function adduser(Request $request)
    {
        
        // Validate the request
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required',
            'username' => 'required|string',
            'password' => 'required|string',
            'role' => 'required|string',
        ]);

        // Save to the database
        $user = userModel::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'username' => $request->username,
            'password' => md5($request->password),
            'role' => $request->role,
        ]);

        if ($user) {
            session()->flash('icon', 'success');
            session()->flash('title', 'Berhasil');
            session()->flash('message', 'User berhasil ditambahkan');
        } else {
            session()->flash('icon', 'error');
            session()->flash('title', 'Gagal');
            session()->flash('message', 'User gagal ditambahkan');
        }

        // Redirect back with a success message
        return redirect()->back()->with('success', 'Data added successfully!');
    }

    public function edituser($id)
    {
        $user = userModel::where('id_admin', $id)->first();

        $data = [
            'user' => $user
        ];
        return view('edituser', $data);
    }

    public function saveedituser(Request $request)
    {
        $id = $request->id_admin;
        $nama = $request->nama;
        $email = $request->email;
        $username = $request->username;
        $password = $request->password;
        $role = $request->role;

        userModel::where('id_admin', $id)->update([
            'nama' => $request->nama,
            'email' => $request->email,
            'username' => $request->username,
            'password' => md5($request->password),
            'role' => $request->role,
        ]);

        return redirect('/user');
    }

    public function deleteuser(Request $request)
    {
        $id_admin = $request->id_admin;
        $user = userModel::where('id_admin', $id_admin)->delete();

        if ($user) {
            session()->flash('icon', 'success');
            session()->flash('title', 'Berhasil');
            session()->flash('message', 'User berhasil dihapus');

            return response([
                'status' => true,
                "message" => "User Berhasil Dihapus",
            ], 200);
        } else {
            session()->flash('icon', 'error');
            session()->flash('title', 'Gagal');
            session()->flash('message', 'User gagal dihapus');

            return response([
                'status' => false,
                "message" => "User Gagal Dihapus",
            ], 200);
        }
    }
}
