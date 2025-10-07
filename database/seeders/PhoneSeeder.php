<?php

namespace Database\Seeders;

use App\Models\Phone;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PhoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear 100 teléfonos usando el factory (ya incluye category_id y barcode)
        Phone::factory()->count(100)->create();

        $this->command->info('Se han creado ' . Phone::count() . ' teléfonos en la base de datos.');
    }
}
