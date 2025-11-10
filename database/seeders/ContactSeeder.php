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
class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Contact::create([
            'user_id' => '4',
            'email' => 'namiichawn@gmail.com',
            'subjek' => 'Saran',
            'pesan' => 'Seehat Sehat Brow',
        ]);

        Contact::create([
            'user_id' => '4',
            'email' => 'namiichawn@gmail.com',
            'subjek' => 'Kritik',
            'pesan' => 'Seehat Sehat Brow',
        ]);

        Contact::create([
            'user_id' => '4',
            'email' => 'namiichawn@gmail.com',
            'subjek' => 'Pertanyaan',
            'pesan' => 'Seehat Sehat Brow',
        ]);


    }
}
