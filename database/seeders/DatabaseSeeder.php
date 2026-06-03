<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kategori;
//use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    //use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'nama' => 'Administrator',
            'email' => 'admin@gmail.com',
            'role' => '1',
            'status' => 1,
            'hp' => '081234567890',
            'password' => bcrypt('P@55word'),
        ]);

        User::create([
            'nama' => 'Tegar Nikolas',
            'email' => 'tegarniko@gmail.com',
            'role' => '0',
            'status' => 1,
            'hp' => '080987654321',
            'password' => bcrypt('P@55word'),
        ]);

        #data kategori 
        Kategori::create([ 
        'nama_kategori' => 'Keyboard', 
        ]); 
        Kategori::create([ 
        'nama_kategori' => 'Headphone', 
        ]); 
        Kategori::create([ 
        'nama_kategori' => 'Microphone', 
        ]); 
        Kategori::create([ 
        'nama_kategori' => 'Webcam', 
        ]); 
        Kategori::create([ 
        'nama_kategori' => 'Mousepad', 
        ]);
    }
}
