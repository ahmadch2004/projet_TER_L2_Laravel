<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
		$password = Hash::make('password');
		
        $user = User::create([
            'name' => 'Admin',
            'f_name' => 'Istrateur',
            'email' => 'admin@istrateur.fr',
			'password' => $password,
        ]);
        $user->assignRole('admin');
        
        $user = User::create([
            'name' => 'Ex',
            'f_name' => 'Pert',
            'email' => 'ex@pert.fr',
			'password' => $password,
        ]);
        $user->assignRole('expert');

        $user = User::create([
            'name' => 'Collec',
            'f_name' => 'tionneur',
            'email' => 'collec@tionneur.fr',
			'password' => $password,
        ]);
        $user->assignRole('collectionneur');
    }
}
