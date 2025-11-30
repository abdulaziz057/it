<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class News extends Seeder
{
    public function run()
    {
        // hapus semua data lama
        $this->db->table('news')->truncate();

        // membuat data baru
        $news_data = [
            [
                'title' => 'Selamat datang di Codeigniter',
                'slug'  => 'codeigniter-intro',
                'content' => 'Pengenalan Codeigniter untuk Pemula.'
            ],
            [
                'title' => 'Hello World',
                'slug' => 'hello-world',
                'content' => 'Hello World, ini contoh artikel'
            ],
            [
                'title' => 'Meetup komunitas Codeigniter Indonesia',
                'slug'	=> 'codeigniter-meetup',
                'content' => 'Seru sekali meetup perdana komunitas codeigniter..'
            ]
        ];

        foreach($news_data as $data){
            $this->db->table('news')->insert($data);
        }
    }
}
