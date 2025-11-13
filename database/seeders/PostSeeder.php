<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder // Renomeado para refletir a nova lógica
{
    public function run(): void
    {
        // 💡 SOLUÇÃO DE MEMÓRIA E TEMPO
        ini_set('memory_limit', '512M'); 
        set_time_limit(0); 
        
        $faker = Faker::create('pt_BR');
        $now = Carbon::now();

        $batchSize = 1000;      // CRÍTICO: Insere em lotes de 1000
        $totalPosts = 10000;    
        
        $postsBatch = [];       // Array temporário para o lote
        
        // IDs para distribuição realista
        $maxUserId = 10;        // Assume que o UserSeeder criou IDs de 1 a 10
        $maxCategoryId = 3;     
        
        DB::table('posts')->truncate(); // Limpa antes de popular
        $this->command->info('Iniciando a geração de 10.000 posts distribuídos.');

        for ($i = 0; $i < $totalPosts; $i++) {
            
            // 🛑 DISTRIBUIÇÃO REALISTA: user_id aleatório entre 1 e 10
            $user_id_aleatorio = rand(1, $maxUserId); 
            $category_id_aleatorio = rand(1, $maxCategoryId);
            
            $postsBatch[] = [
                'user_id' => $user_id_aleatorio,
                'category_id' => $category_id_aleatorio,
                'title' => $faker->sentence(6, true),
                'text' => $faker->paragraphs(3, true),
                'published_at' => $faker->dateTimeBetween('-1 years', 'now'),
                'created_at' => $now,
                'updated_at' => $now,
            ];

            // 🛑 CRÍTICO: Executa a inserção a cada 1000 registros
            if (($i + 1) % $batchSize === 0) {
                DB::table('posts')->insert($postsBatch);
                $postsBatch = []; // Limpa o array para liberar memória
                $this->command->info("   -> Lote inserido: " . ($i + 1) . "/" . $totalPosts);
            }
        }
        
        // Insere o lote final (se o total não for um múltiplo exato)
        if (!empty($postsBatch)) {
            DB::table('posts')->insert($postsBatch);
        }

        $this->command->info('População de 10.000 posts concluída.');
    }
}