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

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();
        $materis = Materi::all();
        $kelas = Kelas::all();
        $contacts = Contact::all();

        // --- Hitung total data ---
        $userCount = User::count();
        $kelasCount = Kelas::count();
        $materiCount = Materi::count();
        $kontakCount = Contact::count();
        $latestMateri = Materi::with('user')->latest()->take(3)->get();
    $latestUsers = User::with('kelas')->latest()->take(3)->get();
    $latestKontak = Contact::latest()->take(3)->get();
    $latestKelas = Kelas::latest()->take(3)->get();

    return view('admin.dashboard', compact(
        'kelasCount',
        'userCount',
        'materiCount',
        'kontakCount',
        'latestMateri',
        'latestUsers',
        'latestKontak',
        'latestKelas',
            'kelas',
            'users',
            'materis',
            'contacts'
        ));
    }
}
