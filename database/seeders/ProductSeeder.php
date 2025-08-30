<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Chunk insert for performance
        $batchSize = 5000;
        $totalRecords = 20000;

        for ($i = 0; $i < $totalRecords / $batchSize; $i++) {
            Product::factory()->count($batchSize)->create();
        }
    }
}
