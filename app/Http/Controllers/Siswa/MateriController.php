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

class MateriController extends Controller
{
    public function index(Request $request)
{
    $query = Materi::query();

    // Search judul
    if ($request->filled('search')) {
        $query->where('judul', 'like', '%' . $request->search . '%');
    }

    // Filter bahasa (misal Bahasa Indonesia, Bahasa Jawa, Bahasa Inggris)
    if ($request->filled('kategori_bahasa')) {
        $query->where('kategori_bahasa', $request->kategori_bahasa);
    }

    // Filter kategori lewat query string ?kategori=
    if ($request->filled('kategori_bahasa')) {
        $query->where('kategori_bahasa', $request->kategori_bahasa);
    }

    // Filter kelas
    if ($request->filled('kelas')) {
        $query->where('kelas', $request->kelas);
    }

    $materis = $query->paginate(16);

    if ($request->ajax()) {
        return view('partials.materi_grid', compact('materis'))->render();
    }

    return view('siswa.materi', compact('materis'));
}



    // Detail materi
    public function show($id)
    {
        $materi = Materi::findOrFail($id);
        return view('siswa.materi-detail', compact('materi'));
    }

}
