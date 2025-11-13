<?php

namespace Database\Seeders;

Use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{

    public function run(): void
    {
        $faker = Faker::create('pt_BR');
        $categories = [];
        $now = Carbon::now();
        $categories_names = [
            'Esportes',
            'Negocios e financas',
            'Estilo de vida',
            'Saude e bem-estar',
            'Viagens e turismo'
        ];

        foreach ($categories_names as $name) {
            $categories[] = [
                'name' => $name,
                'description' => $faker->sentence(),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        DB::table('categories')->insert($categories);
    }
}
