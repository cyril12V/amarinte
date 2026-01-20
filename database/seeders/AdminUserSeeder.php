<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@amarinte.com'],
            [
                'name' => 'Admin Amarinte',
                'password' => Hash::make('admin123'),
            ]
        );
        
        $this->command->info('Utilisateur admin créé avec succès !');
        $this->command->info('Email: admin@amarinte.com');
        $this->command->info('Mot de passe: admin123');
    }
}
