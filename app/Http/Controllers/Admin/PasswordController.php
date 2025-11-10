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

class PasswordController extends Controller
{
    public function index($id)
    {
        $user = User::findOrFail($id);

        // Cek role admin (optional, bisa dihapus kalau semua user boleh akses)
        if ($user->role !== 'admin') {
            return redirect()->back()->withErrors(['unauthorized' => 'Hanya admin yang bisa mengubah password ini.']);
        }

        return view('admin.password.change-password', compact('user'));
    }

    /**
     * Update password user tertentu
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Cek role admin (optional)
        if ($user->role !== 'admin') {
            return redirect()->back()->withErrors(['unauthorized' => 'Hanya admin yang bisa mengubah password ini.']);
        }

        $request->validate([
            'current_password' => 'required',
            'password' => 'required|confirmed|min:6',
        ]);


        // Pastikan password lama cocok
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama salah']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('admin.password.change-password', $user->id)
                         ->with('success', 'Password berhasil diubah!');
    }

}
