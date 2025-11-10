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

class KontakController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Contact::with('user');

        // 🔍 Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        // 🎯 Filter subjek
        if ($request->filled('subjek')) {
            $query->where('subjek', 'like', "%{$request->subjek}%");
        }

        // Pagination 1 row per page
        $contacts = $query->latest()->paginate(1);
        // agar link pagination mempertahankan parameter filter/search
        $contacts->appends($request->except('page'));

        // Jika AJAX, kembalikan seluruh partial tabel (termasuk pagination)
        if ($request->ajax()) {
            return view('admin.contact.table', compact('contacts'))->render();
        }

        return view('admin.dashboard-kontak', compact('contacts'));
    }


}
