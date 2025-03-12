<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class CategoriesSeeder extends SeederTemplate
{
    /**
     * Total categories to create
     */
    protected int $mainCategoryCount = 3; // We have 3 main categories
    protected int $subCategoryCount = 18; // Subcategories count (6 + 5 + 7)

    /**
     * Prepare the seeder by calculating total items
     */
    protected function prepare(): void
    {
        $this->totalItems = $this->mainCategoryCount + $this->subCategoryCount; // Total = main categories + subcategories
    }

    /**
     * Actual seeding logic
     */
    protected function seed(): void
    {
        // Main categories
        $mainCategories = [
            ['name' => 'Période', 'description' => 'Époques de production musicale'],
            ['name' => 'Type de Collection', 'description' => 'Classifications pour les collectionneurs'],
            ['name' => 'Origine', 'description' => 'Provenance géographique des enregistrements']
        ];

        $mainCategoryIds = [];
        $categoryInserts = [];
        foreach ($mainCategories as $category) {
            $categoryInserts[] = [
                'name' => $category['name'],
                'description' => $category['description'],
                'parent_category_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Insert main categories in batches
        foreach (array_chunk($categoryInserts, $this->batchSize) as $chunk) {
            DB::table('categories')->insert($chunk);
            $this->advanceProgress(count($chunk)); // Track progress
        }

        // Get IDs of inserted main categories
        $mainCategoryIds = DB::table('categories')->whereNull('parent_category_id')->pluck('id')->toArray();

        // Subcategories
        $subCategories = [
            // Périodes
            [
                'parent' => 'Période',
                'subcategories' => [
                    'Années 50', 'Années 60', 'Années 70',
                    'Années 80', 'Années 90', 'Années 2000'
                ]
            ],
            // Types de Collection
            [
                'parent' => 'Type de Collection',
                'subcategories' => [
                    'Édition Limitée', 'Collector',
                    'Import', 'Réédition', 'Première Édition'
                ]
            ],
            // Origines
            [
                'parent' => 'Origine',
                'subcategories' => [
                    'Musique Française', 'Musique Américaine',
                    'Musique Britannique', 'Musique Africaine',
                    'Musique Latino', 'Musique Européenne'
                ]
            ]
        ];

        // Insert subcategories
        $subCategoryInserts = [];
        foreach ($subCategories as $categoryGroup) {
            $parentId = DB::table('categories')
                ->where('name', $categoryGroup['parent'])
                ->value('id');

            foreach ($categoryGroup['subcategories'] as $subcategoryName) {
                $subCategoryInserts[] = [
                    'name' => $subcategoryName,
                    'description' => 'Sous-catégorie de ' . $categoryGroup['parent'],
                    'parent_category_id' => $parentId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        // Insert subcategories in batches
        foreach (array_chunk($subCategoryInserts, $this->batchSize) as $chunk) {
            DB::table('categories')->insert($chunk);
            $this->advanceProgress(count($chunk)); // Track progress
        }
    }
}
