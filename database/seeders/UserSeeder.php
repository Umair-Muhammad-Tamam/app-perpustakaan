<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'email' => 'admin@pens.ac.id',
                'name' => 'Bambang Sutrisno',
                'role' => 'admin',
            ],
            [
                'email' => 'petugas1@pens.ac.id',
                'name' => 'Siti Rahmawati',
                'role' => 'petugas',
            ],
            [
                'email' => 'petugas2@pens.ac.id',
                'name' => 'Ahmad Fauzi',
                'role' => 'petugas',
            ],
        ];

        foreach ($users as $data) {
            $user = User::firstOrNew([
                'email' => $data['email'],
            ]);

            $user->name = $data['name'];
            $user->role = $data['role'];

            if (!$user->exists) {
                $user->password = Hash::make('password');
            }

            $user->save();
        }
    }
}
