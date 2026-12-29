<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insertOrIgnore([
            ['name' => 'apple'],
            ['name' => 'guava'],
            ['name' => 'banana'],
            ['name' => 'melon'],
            ['name' => 'kiwi'],
        ]);
    }
}
