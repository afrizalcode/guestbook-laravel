<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Guestbook;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // Tampilkan form login admin
    public function loginForm()
    {
        return view('admin.login');
    }

    // Proses login admin
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Gunakan guard admin
        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah']);
    }

    // Tampilkan dashboard admin
    public function dashboard()
    {
        $guests = Guestbook::latest()->get();
        return view('admin.dashboard', compact('guests'));
    }

    // Hapus tamu dari dashboard admin
    public function destroy($id)
    {
        $guest = Guestbook::findOrFail($id);
        $guest->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Pesan tamu berhasil dihapus');
    }

    // Logout admin
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();        // logout admin
        $request->session()->invalidate();     // hapus session lama
        $request->session()->regenerateToken(); // buat CSRF token baru

        return redirect()->route('admin.login');
    }

}
