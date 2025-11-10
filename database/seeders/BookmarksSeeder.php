<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Kelas;
use App\Models\Contact;
use App\Models\Materi;
use App\Models\Bookmark;

class BookmarksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Bookmark::Create([
            'user_id' => '4',
            'materi_id' => '1'
        ]);

        Bookmark::Create([
            'user_id' => '5',
            'materi_id' => '2'
        ]);
        
        Bookmark::Create([
            'user_id' => '6',
            'materi_id' => '3'
        ]);
        
        Bookmark::Create([
            'user_id' => '4',
            'materi_id' => '4'
        ]);
        
        Bookmark::Create([
            'user_id' => '5',
            'materi_id' => '5'
        ]);
        
        Bookmark::Create([
            'user_id' => '6',
            'materi_id' => '6'
        ]);
        
        Bookmark::Create([
            'user_id' => '4',
            'materi_id' => '7'
        ]);
        
        Bookmark::Create([
            'user_id' => '5',
            'materi_id' => '8'
        ]);

        Bookmark::Create([
            'user_id' => '6',
            'materi_id' => '9'
        ]);
    }
}
