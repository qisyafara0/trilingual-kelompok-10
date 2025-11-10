<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Kelas;

class UserController extends Controller
{
    /**
     * Tampilkan daftar user.
     */
     public function index(Request $request)
    {
        $query = User::with('kelas');

        // 🔍 Filter berdasarkan search (nama / nis)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        // 🧩 Filter role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // 🧩 Filter kelas
        if ($request->filled('kelas')) {
            $query->where('kelas_id', $request->kelas);
        }

        // Pagination: 1 row per page
        $users = $query->orderBy('nama')->paginate(10);
        // agar link pagination mempertahankan parameter filter/search
        $users->appends($request->except('page'));

        $kelas = Kelas::all();

        // Jika request AJAX → kirim keseluruhan partial tabel (termasuk pagination & modal)
        if ($request->ajax()) {
            return view('admin.user.table', compact('users'))->render();
        }

        return view('admin.dashboard-user', compact('users', 'kelas'));
    }




    /**
     * Tampilkan form tambah user.
     */
    public function create()
    {
        $kelas = Kelas::all();
        return view('admin.user.create', compact('kelas'));
    }

    /**
     * Simpan user baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|string|max:20|unique:users,nis',
            'nama' => 'required|string|max:255',
            'role' => 'required|in:admin,siswa',
            'password' => 'required|string|min:6',
            'kelas_id' => 'nullable|exists:kelas,id',
        ]);

        $user = User::create([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'role' => $request->role,
            'password' => Hash::make($request->password),
            'kelas_id' => $request->role === 'siswa' ? $request->kelas_id : null,
        ]);

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'User "' . $user->nama . '" berhasil ditambahkan!');
    }

    /**
     * Tampilkan form edit user.
     */
    public function edit($id)
    {
        $kelas = Kelas::all();
        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user', 'kelas'));
    }

    /**
     * Update user yang sudah ada.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nis' => 'required|string|max:20|unique:users,nis,' . $id,
            'nama' => 'required|string|max:255',
            'role' => 'required|in:admin,siswa',
            'kelas_id' => 'required_if:role,siswa|nullable|exists:kelas,id',
            'password' => 'nullable|string|min:6',
        ]);

        $user->update([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'kelas_id' => $request->role === 'siswa' ? $request->kelas_id : null,
            'role' => $request->role,
        ]);

        // Jika password diisi, update juga
        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($request->password),
            ]);
        }

        return redirect()->route('admin.user.index')
            ->with('success', 'User "' . $user->nama . '" berhasil diupdate!');
    }

    /**
     * Hapus user.
     */
    public function destroy($id)
    {
        $users = User::findOrFail($id);
        $namauser = $users->nama;
        $users->delete();

        return redirect()->route('admin.user.index')->with('success', 'User "' . $users->nama . '" berhasil dihapus!');
    }
}
