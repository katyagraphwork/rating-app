<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'email'    => 'admin@mail.ru',
            'password' => 'password', 
        ];
        $this->db->table('users')->insert($data);
    }
}