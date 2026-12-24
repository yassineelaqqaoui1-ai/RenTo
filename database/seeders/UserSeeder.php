<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew([
            'email' => 'admin@rento.ma'
        ]);

        $admin->name = 'Admin RenTo';
        $admin->password = Hash::make('Admin123!');
        $admin->telephone = '0600000001';
        $admin->role = 'admin';
        $admin->save();

        $client = User::firstOrNew([
            'email' => 'client@rento.ma'
        ]);

        $client->name = 'Client Test';
        $client->password = Hash::make('Client123!');
        $client->telephone = '0600000002';
        $client->role = 'client';
        $client->save();
    }
}