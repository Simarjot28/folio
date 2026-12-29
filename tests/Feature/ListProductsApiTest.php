<?php

namespace Tests\Feature;

use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListProductsApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_the_five_seeded_fruits(): void
    {
        $this->seed(ProductSeeder::class);

        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonCount(5)
            ->assertJsonPath('0.name', 'apple')
            ->assertJsonPath('1.name', 'guava')
            ->assertJsonPath('2.name', 'banana')
            ->assertJsonPath('3.name', 'melon')
            ->assertJsonPath('4.name', 'kiwi');
    }
}
