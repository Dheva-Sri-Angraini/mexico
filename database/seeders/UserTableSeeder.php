<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = array(
            [
                'name' => 'Dheva Sri Angraini',
                'email' => 'dheva@gmail.com',
                'password' => bcrypt('123'),
                'foto' => '/img/logo-20250131202415.jpg',
                'level' => 1
            ],
            [
                'name' => 'Mardanus',
                'email' => 'mardanus@gmail.com',
                'password' => bcrypt('123'),
                'foto' => '/img/logo-20250218081250.jpeg',
                'level' => 1
            ],
            [
                'name' => 'Teteh Yulia',
                'email' => 'kasir1@gmail.com',
                'password' => bcrypt('123'),
                'foto' => '/img/user.jpg',
                'level' => 2
            ]
        );

        array_map(function (array $user) {
            User::query()->updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }, $users);
    }
}
