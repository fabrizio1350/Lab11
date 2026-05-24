<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Puedes dejar este usuario de prueba si lo necesitas...
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

            $this->call([
        UserSeeder::class,      // Primero usuarios
        CategoriaSeeder::class,
        ProductoSeeder::class,
        ]);
      // --- AQUÍ COLOCAS TU CÓDIGO ---
    
        $this->call([
            CategoriaSeeder::class,  // Primero categorías (productos dependen de ellas)
            ProductoSeeder::class,
        ]);

    }

}