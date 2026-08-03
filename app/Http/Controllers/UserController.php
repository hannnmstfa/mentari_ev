<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{
    public function index()
    {
        $user = User::all();
        return view("user.index", compact("user"));
    }
    public function create()
    {
        return view("user.create");
    }
    public function store(Request $request)
    {
        $request->validate([
            "name" => "required|string|max:225",
            "email" => "required|string|max:225",
            "password" => "required|string|max:225",
            "role" => "required|string|max:225",
        ]);
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'password_show' => $request->password,
            'role' => $request->role,
        ]);
        Alert::success('Berhasil', 'Berhasil Menambahkan User');
        return redirect()->route('user.index');
    }
    public function edit($id)
    {
        $user = User::find($id);
        return view('user.edit', compact('user'));
    }
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $request->validate([
            "name" => "required|string|max:225",
            "email" => "required|string|max:225",
            "password" => "nullable|string|max:225",
            "role" => "required|string|max:225",
        ]);
        if ($request) {
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password) ?? $user->password,
                'password_show' => $request->password ?? $user->password_show,
                'role' => $request->role,
            ]);
            Alert::success('Sukses', 'Berhasil Mengubah Data user');
            return redirect()->route('user.index');
        } else {
            Alert::error('Gagal', 'Tidak Dapat Mengubah Data user');
            return redirect()->route('user.index');
        }
    }
    public function destroy($id){
        $user = User::findOrFail($id);
        $user->delete();
        Alert::success('Sukses','Berhasil menghapus pengguna');
        return back();
    }
}
