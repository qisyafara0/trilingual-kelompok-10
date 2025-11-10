<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Materi;
use App\Models\Contact;
use App\Models\Bookmark;
use App\Models\Kelas;

class ContactController extends Controller
{
    /**
     * Tampilkan form kontak siswa
     */
    public function create()
    {
        $user = Auth::user();

        // Ambil semua pesan yang dikirim siswa login
        $contacts = Contact::where('user_id', $user->id)
                            ->latest()
                            ->get();

        return view('siswa.contact', compact('contacts', 'user'));
    }

    /**
     * Simpan data kontak
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'nullable|email|max:255',
            'subjek' => 'required|in:Saran,Kritik,Pertanyaan,Lainnya',
            'pesan' => 'required|string|min:5',
        ]);

        Contact::create([
            'user_id' => Auth::id(),
            'email' => $request->email,
            'subjek' => $request->subjek,
            'pesan' => $request->pesan,
        ]);

        return redirect()->route('siswa.contact.create')
                         ->with('success', 'Pesan Anda berhasil dikirim!');
    }

    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);

        // Cek agar siswa hanya bisa hapus pesan miliknya sendiri
        if ($contact->user_id !== Auth::id()) {
            return redirect()->back()->withErrors(['unauthorized' => 'Anda tidak memiliki izin untuk menghapus pesan ini.']);
        }

        $contact->delete();

        return redirect()->route('siswa.contact.create')->with('success', 'Pesan berhasil dihapus!');
    }
}
