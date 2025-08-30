<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductImportTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_creates_a_product_from_imported_data()
    {
        $data = [
            'name' => 'Test Product',
            'description' => 'This is a test product',
            'price' => 99.99,
            'category' => 'Electronics',
            'stock' => 50,
            'image' => 'products/default.png'
        ];

        $product = Product::create($data);

        $this->assertDatabaseHas('products', [
            'name' => 'Test Product',
            'price' => 99.99
        ]);
    }
}
