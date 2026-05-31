<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\ComposantsSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {  
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
             'nom' => 'DEWIL',
             'prenom' => 'BRAYAN',
             'password' => bcrypt('ADMIN1234'), 
             'niveau' => 'Licence 2',
              'is_admin' => true,
            ]
        );


        $this->call(ComposantsSeeder::class);
    }
}
