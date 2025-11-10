<?php

namespace App\Http\Controllers\Guest;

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

class AuthController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nis' => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt(['nis' => $credentials['nis'], 'password' => $credentials['password']])) {
            $user = Auth::user();
            if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
            } elseif ($user->role === 'siswa') {
                return redirect()->route('siswa.beranda');
            } else {
                Auth::logout();
                return redirect()->route('login')->with('error', 'Role tidak dikenali!');
            }

        }
        return back()->with('error', 'NIS atau password salah!');
    }

    // Logout
    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}
