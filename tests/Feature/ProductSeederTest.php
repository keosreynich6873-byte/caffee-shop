<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_running_the_database_seeder_twice_does_not_duplicate_products(): void
    {
        $seeder = new DatabaseSeeder();
        $seeder->run();
        $initialCount = Product::count();

        $seeder->run();

        $this->assertSame($initialCount, Product::count());
    }
}
