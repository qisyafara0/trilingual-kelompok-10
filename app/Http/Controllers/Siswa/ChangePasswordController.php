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

class ChangePasswordController extends Controller
{
    public function index($id)
    {
        $user = User::findOrFail($id);

        // Cek role siswa
        if ($user->role !== 'siswa') {
            return redirect()->back()->withErrors(['unauthorized' => 'Hanya siswa yang dapat mengubah password ini.']);
        }

        return view('siswa.password.change-password', compact('user'));
    }

    /**
     * Proses ubah password siswa
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Cek role siswa
        if ($user->role !== 'siswa') {
            return redirect()->back()->withErrors(['unauthorized' => 'Hanya siswa yang dapat mengubah password ini.']);
        }

        $request->validate([
            'current_password' => 'required',
            'password' => 'required|confirmed|min:6',
        ]);

        // Cek password lama
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama salah']);
        }

        // Update password
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()
            ->route('siswa.profile')
            ->with('success', 'Password berhasil diubah!');
    }

}
