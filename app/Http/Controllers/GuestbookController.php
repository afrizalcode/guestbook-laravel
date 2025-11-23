<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guestbook;

class GuestbookController extends Controller
{
    // Menampilkan halaman buku tamu
    public function index()
    {
        $guests = Guestbook::latest()->get();
        return view('guestbook.index', compact('guests'));
    }

    // Menyimpan tamu baru
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'message' => 'required|string',
        ]);

        // Mass assignment aman: hanya kolom yang ada di database
        Guestbook::create($request->only(['name', 'email', 'message']));

        return redirect()->back()->with('success', 'Pesan berhasil ditambahkan!');
    }
}
