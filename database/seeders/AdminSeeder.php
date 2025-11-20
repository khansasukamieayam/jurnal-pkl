<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        if (!User::where('role', 'admin')->exists()) {
        User::updateOrCreate(
            ['email' => 'admin123@gmail.com'], 
            [
                'name' => 'Administrator',
                'password' => Hash::make('123#'), 
                'role' => 'admin',
            ]
        );
    }
        if (!User::where('role', 'pembimbing')->exists()) {
        User::updateOrCreate(
            ['email' => 'pembimbing123@gmail.com'],
            [
                'name' => 'Pembimbing',
                'password' => Hash::make('1004'),
                'role' => 'pembimbing',
            ]
            );
    }
        if (!User::where('role', 'siswa')->exists()) {        
        User::updateOrCreate(
            ['email' => 'siswa123@gmail.com'],
            [
                'name' => 'Siswa',
                'password' => Hash::make('2008'),
                'role' => 'siswa'
            ]
        );   
       
    }
}
}