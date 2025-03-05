<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('fr_FR');

        // Main categories
        $mainCategories = [
            ['name' => 'Genre Musical', 'description' => 'Catégories principales de styles musicaux'],
            ['name' => 'Période', 'description' => 'Époques de production musicale'],
            ['name' => 'Type de Collection', 'description' => 'Classifications pour les collectionneurs'],
            ['name' => 'Origine', 'description' => 'Provenance géographique des enregistrements']
        ];

        $mainCategoryIds = [];
        foreach ($mainCategories as $category) {
            $id = DB::table('categories')->insertGetId([
                'name' => $category['name'],
                'description' => $category['description'],
                'parent_category_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $mainCategoryIds[] = $id;
        }

        // Subcategories
        $subCategories = [
            // Genres Musicaux
            [
                'parent' => 'Genre Musical',
                'subcategories' => [
                    'Rock', 'Jazz', 'Classique', 'Électronique',
                    'Funk', 'Soul', 'Hip-Hop', 'Punk',
                    'Blues', 'Folk', 'Métal', 'Disco'
                ]
            ],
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

        foreach ($subCategories as $categoryGroup) {
            $parentId = DB::table('categories')
                ->where('name', $categoryGroup['parent'])
                ->value('id');

            foreach ($categoryGroup['subcategories'] as $subcategoryName) {
                DB::table('categories')->insert([
                    'name' => $subcategoryName,
                    'description' => 'Sous-catégorie de ' . $categoryGroup['parent'],
                    'parent_category_id' => $parentId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
