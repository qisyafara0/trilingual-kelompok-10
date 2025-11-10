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

class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index(Request $request)
{
    $query = Kelas::query();

    // 🔍 Searching by nama_kelas (LIKE)
    if ($request->filled('search')) {
        $query->where('nama_kelas', 'like', '%' . $request->search . '%');
    }

    // 🏫 Filter berdasarkan jurusan (PPLG, Kuliner, TO, TPFL, Busana)
    if ($request->filled('jurusan')) {
        $query->where('nama_kelas', 'like', '%' . $request->jurusan . '%');
    }

    // paginate 10 per page, urutkan dan tambahkan query params (kecuali page) ke links
    $kelas = $query->orderBy('nama_kelas', 'asc')->paginate(10);
    $kelas->appends($request->except('page'));

    // 🔁 Jika request AJAX, kirim seluruh partial tabel (termasuk pagination)
    if ($request->ajax()) {
        return view('admin.kelas.table', compact('kelas'))->render();
    }

    return view('admin.dashboard-kelas', compact('kelas'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.kelas.create'); // Form tambah kelas
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_kelas' => 'required|string|max:255|unique:kelas,nama_kelas',
        ]);

        // Simpan ke database
        Kelas::create([
            'nama_kelas' => $request->nama_kelas,
        ]);

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil ditambahkan!');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $kelas = Kelas::findOrFail($id);
        return view('admin.kelas.edit', compact('kelas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        // Validasi input
        $request->validate([
            'nama_kelas' => 'required|string|max:255|unique:kelas,nama_kelas,' . $kelas->id,
        ]);

        // Update data
        $kelas->update([
            'nama_kelas' => $request->nama_kelas,
        ]);

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas "' . $kelas->nama_kelas . '" berhasil diperbarui.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        $namaKelas = $kelas->nama_kelas;
        $kelas->delete();

        return redirect()->route('admin.kelas.index')
            ->with('success', 'Kelas "' . $namaKelas . '" berhasil dihapus.');
    }

}
