<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TagsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            'Nouveau',
            'Rare',
            'Collector',
            'Import',
            'Limité',
            'Réédition',
            'Original',
            'Promotion',
            'Stock limité',
            'Tendance',
            'Top ventes',
            'Coup de cœur',
            'Recommandé',
            'Édition spéciale',
            'Première édition'
        ];

        $insertTags = [];

        foreach ($tags as $tag) {
            $insertTags[] = [
                'name' => $tag,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Insert the data in chunks
        foreach (array_chunk($insertTags, 20) as $chunk) {
            DB::table('tags')->insert($chunk);
        }
    }
}
