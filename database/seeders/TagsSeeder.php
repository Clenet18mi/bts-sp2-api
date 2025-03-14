<?php

namespace Database\Seeders;

use App\Enums\Tag;
use Illuminate\Support\Facades\DB;

class TagsSeeder extends SeederTemplate
{
    /**
     * Prepare the seeder by calculating total items
     */
    protected function prepare(): void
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

        $this->totalItems = count($tags);
    }

    /**
     * Actual seeding logic
     */
    protected function seed(): void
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
                'tag_type' => Tag::VINYL,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Use the batchInsert method from the template
        $this->batchInsert('tags', $insertTags, 20);
    }
}
