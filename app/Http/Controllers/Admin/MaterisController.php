<?php

namespace App\Http\Controllers\Admin;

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

class MaterisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index(Request $request)
    {
        $query = Materi::with('user');

        // Filter pencarian
        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        // Filter kelas
        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        // Filter kategori bahasa
        if ($request->filled('kategori_bahasa')) {
            $query->where('kategori_bahasa', $request->kategori_bahasa);
        }

        // Pagination: 1 row per page
        $materis = $query->latest()->paginate(10);
        // agar link pagination mempertahankan parameter filter/search
        $materis->appends($request->except('page'));

        // Jika AJAX, kembalikan seluruh partial tabel (termasuk pagination)
        if ($request->ajax()) {
            return view('admin.materi.table', compact('materis'))->render();
        }

        return view('admin.dashboard-materi', compact('materis'));
    }

    // -------------------- CRUD --------------------

    public function create()
    {
        return view('admin.materi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kategori_bahasa' => 'required|in:Bahasa Indonesia,Bahasa Inggris,Bahasa Jawa',
            'kelas'     => 'required|in:X,XI,XII',
            'preview'   => 'required|string|max:255|url',
        ]);

        // 🔍 Cek apakah link Google Drive bisa diakses
        if (!$this->isGoogleDriveAccessible($request->preview)) {
            return back()
                ->withErrors(['preview' => 'Link Google Drive tidak bisa diakses atau sudah dihapus.'])
                ->withInput();
        }

        $materi = \App\Models\Materi::create([
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'kategori_bahasa' => $request->kategori_bahasa,
            'kelas'     => $request->kelas,
            'preview'   => $request->preview,
            'user_id'   => \Auth::id(),
        ]);

        return redirect()->route('admin.materi.index')
            ->with('success', 'Materi "' . $materi->judul . '" ditambahkan!');
    }

    public function edit($id)
    {
        $materi = Materi::findOrFail($id);
        return view('admin.materi.edit', compact('materi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kategori_bahasa' => 'required|in:Bahasa Indonesia,Bahasa Inggris,Bahasa Jawa',
            'kelas'     => 'required|in:X,XI,XII',
            'preview'   => 'required|string|max:255|url',
        ]);

        // 🔍 Validasi ulang link Google Drive
        if (!$this->isGoogleDriveAccessible($request->preview)) {
            return back()
                ->withErrors(['preview' => 'Link Google Drive tidak bisa diakses atau sudah dihapus.'])
                ->withInput();
        }

        $materi = Materi::findOrFail($id);
        $materi->update([
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'kategori_bahasa' => $request->kategori_bahasa,
            'kelas'     => $request->kelas,
            'preview'   => $request->preview,
            'user_id'   => \Auth::id(),
        ]);

        return redirect()->route('admin.materi.index')
            ->with('success', 'Materi "' . $materi->judul . '" diupdate!');
    }

    public function destroy($id)
    {
        $materis = Materi::findOrFail($id);
        $judul = $materis->judul;
        $materis->delete();

        return redirect()->route('admin.materi.index', compact('materis'))->with('success', 'Materi "' . $materis->judul . '" berhasil dihapus!');
    }

    // -------------------- Tambahan: Cek Link Google Drive --------------------

    /**
     * Cek apakah link Google Drive bisa diakses publik
     */
    private function isGoogleDriveAccessible($url)
    {
        // Pastikan link mengandung domain Google Drive
        if (!str_contains($url, 'drive.google.com')) {
            return false;
        }

        // Ambil response header (HEAD)
        $headers = @get_headers($url);

        if (!$headers) {
            return false;
        }

        // Cek apakah status HTTP OK (200)
        return str_contains($headers[0], '200');
    }

}
