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

class MateriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Materi::create([
            'judul'     => 'Teks Laporan Hasil Observasi',
            'deskripsi' => 'Materi Teks Laporan Hasil Observasi',
            'kategori_bahasa' => 'Bahasa Indonesia',
            'kelas'     => 'X',
            'preview'   => 'https://drive.google.com/file/d/1Xk1tpTyF93uXeMN8Cg8md3B7W7nUmWYZ/view?usp=drive_link',
            'user_id'   => '1',
        ]);

        Materi::create([
            'judul'     => 'Teks Argumentasi',
            'deskripsi' => 'Materi Argumentasi',
            'kategori_bahasa' => 'Bahasa Indonesia',
            'kelas'     => 'XI',
            'preview'   => 'https://drive.google.com/file/d/1DeYS0L1Z_2Nvz4IK3yt8JH0RkPhDxGST/view?usp=drive_link',
            'user_id'   => '2',
        ]);
        
        Materi::create([
            'judul'     => 'Surat Lamaran Pekerjaan ',
            'deskripsi' => 'Materi Surat Lamaran Pekerjaan ',
            'kategori_bahasa' => 'Bahasa Indonesia',
            'kelas'     => 'XII',
            'preview'   => 'https://drive.google.com/file/d/1DeYS0L1Z_2Nvz4IK3yt8JH0RkPhDxGST/view?usp=drive_link',
            'user_id'   => '3',
        ]);
        
        Materi::create([
            'judul'     => 'Artikel',
            'deskripsi' => 'Materi Artikel',
            'kategori_bahasa' => 'Bahasa Jawa',
            'kelas'     => 'XII',
            'preview'   => 'https://drive.google.com/file/d/1DeYS0L1Z_2Nvz4IK3yt8JH0RkPhDxGST/view?usp=drive_link',
            'user_id'   => '1',
        ]);
        
        Materi::create([
            'judul'     => 'Macapat',
            'deskripsi' => 'Materi Macapat',
            'kategori_bahasa' => 'Bahasa Jawa',
            'kelas'     => 'XI',
            'preview'   => 'https://drive.google.com/file/d/1DeYS0L1Z_2Nvz4IK3yt8JH0RkPhDxGST/view?usp=drive_link',
            'user_id'   => '2',
        ]);
        
        Materi::create([
            'judul'     => 'Ragam Jenis Teks',
            'deskripsi' => 'Materi Ragam Jenis Teks',
            'kategori_bahasa' => 'Bahasa Jawa',
            'kelas'     => 'X',
            'preview'   => 'https://drive.google.com/file/d/1DeYS0L1Z_2Nvz4IK3yt8JH0RkPhDxGST/view?usp=drive_link',
            'user_id'   => '3',
        ]);
        
        Materi::create([
            'judul'     => 'Fables as a narative text',
            'deskripsi' => 'Materi Fables as a narative text',
            'kategori_bahasa' => 'Bahasa Inggris',
            'kelas'     => 'X',
            'preview'   => 'https://drive.google.com/file/d/1DeYS0L1Z_2Nvz4IK3yt8JH0RkPhDxGST/view?usp=drive_link',
            'user_id'   => '1',
        ]);
        
        Materi::create([
            'judul'     => 'Legends as a narrative texts',
            'deskripsi' => 'Materi Legends as a narrative texts',
            'kategori_bahasa' => 'Bahasa Inggris',
            'kelas'     => 'XI',
            'preview'   => 'https://drive.google.com/file/d/1DeYS0L1Z_2Nvz4IK3yt8JH0RkPhDxGST/view?usp=drive_link',
            'user_id'   => '2',
        ]);
        
        Materi::create([
            'judul'     => 'Descriptive text',
            'deskripsi' => 'Materi Descriptive text',
            'kategori_bahasa' => 'Bahasa Inggris',
            'kelas'     => 'XII',
            'preview'   => 'https://drive.google.com/file/d/1ys0l4ADE1ZTpUo8NjZQz40tO3w3NSaQ9/view?usp=drive_link',
            'user_id'   => '3',
        ]);
    }
}
