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

class HomeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('siswa.beranda', compact('user'));
    }

    // Menampilkan form ganti password
    public function changePassword()
    {
        $user = Auth::user();
        return view('change-password', compact('user'));
    }
}
