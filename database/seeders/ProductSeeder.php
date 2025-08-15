<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $datas = [
            [
                'name' => 'Laptop',
                'description' => 'Gaming laptop with high performance',
                'price' => 1200,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Smartphone',
                'description' => 'Latest model with great camera',
                'price' => 800,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Headphones',
                'description' => 'Noise-cancelling over-ear headphones',
                'price' => 200,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach($datas as $data){
            product::create($data);
        }
    }
}
