<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class HomeController extends Controller
{
    // Menampilkan semua user dan jumlah total user
    public function index()
    {
        $users = User::all();
        $jumlahUser = $users->count(); // Hitung total user

        return view('home', compact('users', 'jumlahUser'));
    }

    // Tampilkan form edit
    public function edit($id)
    {
        $user = User::findOrFail($id); // jika tidak ditemukan akan 404
        return view('edit', compact('user'));
    }

    // Proses update user
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        return redirect()->route('home')->with('success', 'Data berhasil diperbarui.');
    }

    // Proses hapus user
    public function destroy($id)
    {
        $user = User::find($id);
        if ($user) {
            $user->delete();
            return redirect()->route('home')->with('success', 'User berhasil dihapus.');
        } else {
            return redirect()->route('home')->with('error', 'Data user tidak ditemukan.');
        }
    }
}
