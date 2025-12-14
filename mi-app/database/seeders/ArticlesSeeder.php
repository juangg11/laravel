<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticlesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Article::create([
            'title' => 'La inteligencia de los gatos',
            'cuerpo' => 'Los gatos son animales altamente inteligentes y curiosos. Poseen una gran capacidad de adaptación, memoria espacial y habilidades de caza que los convierten en excelentes supervivientes tanto en entornos urbanos como naturales.',
            'date' => '2025-01-15',
            'user_id' => 1,
        ]);

        Article::create([
            'title' => 'La evolución de los videojuegos indie',
            'cuerpo' => 'Los videojuegos indie han ganado gran relevancia en los últimos años gracias a su creatividad y libertad artística. Títulos desarrollados por pequeños equipos han demostrado que no se necesita un gran presupuesto para ofrecer experiencias memorables.',
            'date' => '2025-02-20',
            'user_id' => 1,
        ]);

        Article::create([
            'title' => '¿Qué es Reddit y por qué es tan popular?',
            'cuerpo' => 'Reddit es una plataforma de comunidades donde los usuarios comparten contenido y participan en debates organizados por intereses llamados subreddits. Su sistema de votos permite destacar el contenido más relevante según la comunidad.',
            'date' => '2025-03-10',
            'user_id' => 2,
        ]);
    }
}
