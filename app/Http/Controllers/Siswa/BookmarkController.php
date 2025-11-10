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

class BookmarkController extends Controller
{
    // Menandai materi sebagai bookmark
    public function store($materi_id)
    {
        $user = Auth::user();

        Bookmark::firstOrCreate([
            'user_id' => $user->id,
            'materi_id' => $materi_id
        ]);

        return back()->with('success', 'Materi berhasil di-bookmark!');
    }

    // Menghapus bookmark
    public function destroy($materi_id, Request $request)
    {
        $user = Auth::user();

        Bookmark::where('user_id', $user->id)
            ->where('materi_id', $materi_id)
            ->delete();

        $judul = $request->materi_judul ?: 'materi';

        return back()->with('success', 'Bookmark "' . $judul . '" dihapus!');
    }
}
