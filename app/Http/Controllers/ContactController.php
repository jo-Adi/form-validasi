<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama'    => 'required|min:3',
            'email'   => 'required|email',
            'telepon' => 'required|numeric|min_digits:10|max_digits:13',
            'pesan'   => 'required|min:10',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.min' => 'Nama minimal 3 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'telepon.required' => 'Telepon wajib diisi.',
            'telepon.numeric' => 'Telepon harus berupa angka.',
            'telepon.min_digits' => 'Telepon minimal 10 digit.',
            'telepon.max_digits' => 'Telepon maksimal 13 digit.',
            'pesan.required' => 'Pesan wajib diisi.',
            'pesan.min' => 'Pesan minimal 10 karakter.',
        ]);

        // Simpan data ke database
        Contact::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'pesan' => $request->pesan,
        ]);

        return back()->with('success', 'Pesan berhasil dikirim!');
    }

    // Menampilkan list data
    public function list()
    {
        $contacts = Contact::latest()->get();
        return view('contact-list', compact('contacts'));
    }

    // Menampilkan detail data
    public function show($id)
    {
        $contact = Contact::findOrFail($id);
        return view('contact-detail', compact('contact'));
    }

    // Hapus data
    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return back()->with('success', 'Pesan berhasil dihapus!');
    }
}
