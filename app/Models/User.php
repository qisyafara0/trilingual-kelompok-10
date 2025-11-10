<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // ✅ ubah ini
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable // ✅ ubah dari Model ke Authenticatable
{

    use HasFactory, Notifiable;

    protected $fillable = [
        'nis',
        'nama',
        'role',
        'password',
        'kelas_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];


    // Relasi ke Kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    // Relasi ke Materi
    public function materis()
    {
        return $this->hasMany(Materi::class);
    }

    // Relasi ke Contact
    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }

    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }

    public function bookmarkedMateri()
    {
        return $this->belongsToMany(Materi::class, 'bookmarks');
    }
}
