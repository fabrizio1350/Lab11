<?php
 
namespace Database\Seeders;
 
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use App\Models\Categoria;
 
class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Desactivamos la verificación de llaves foráneas temporalmente
        Schema::disableForeignKeyConstraints();

        // Limpia la tabla antes de insertar (evita duplicados)
        Categoria::truncate();
 
        // 2. Volvemos a activar la verificación inmediatamente después de limpiar
        Schema::enableForeignKeyConstraints();

        $categorias = [
            ['descripcion' => 'Electrónica'],
            ['descripcion' => 'Ropa y Accesorios'],
            ['descripcion' => 'Alimentos y Bebidas'],
            ['descripcion' => 'Hogar y Jardín'],
            ['descripcion' => 'Deportes'],
        ];
 
        foreach ($categorias as $cat) {
            Categoria::create($cat);
        }
 
        $this->command->info('✔ Categorías insertadas: ' . count($categorias));
    }
}