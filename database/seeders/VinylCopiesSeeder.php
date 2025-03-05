<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Faker\Factory as Faker;

class VinylCopiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // First, ensure we have some vinyl records to reference
        $vinylIds = DB::table('vinyls')->pluck('id');

        if ($vinylIds->isEmpty()) {
            $this->command->warn('Aucun disque vinyle trouvé. Veuillez d\'abord peupler la table des vinyls.');
            return;
        }

        $faker = Faker::create('fr_FR');

        $statuses = [
            'disponible' => 'disponible',
            'emprunté' => 'borrowed',
            'en_réparation' => 'under_repair',
            'perdu' => 'lost'
        ];

        $conditions = [
            'parfait' => 'mint',
            'presque_neuf' => 'near_mint',
            'très_bon' => 'very_good',
            'bon' => 'good',
            'passable' => 'fair',
            'mauvais' => 'poor'
        ];

        $suppliers = [
            'Disquaire local',
            'Marché en ligne',
            'Collectionneur privé',
            'Vente aux enchères',
            'Distributeur de musique'
        ];

        $locations = [
            'Rayon principal',
            'Réserve',
            'Vitrine',
            'Salle d\'exposition',
            'Entrepôt',
            'Bureau d\'archivage'
        ];

        $vinylCopies = [];
        $copiesCount = 15000;

        for ($i = 0; $i < $copiesCount; $i++) {
            $acquisitionDate = $faker->optional()->dateTimeBetween('-5 years', 'now');
            $lastInventoryDate = $acquisitionDate ? $faker->optional()->dateTimeBetween($acquisitionDate, 'now') : null;

            $vinylCopies[] = [
                'vinyl_id' => $faker->randomElement($vinylIds),
                'barcode' => $faker->unique()->ean13(),
                'physical_condition' => $faker->randomElement(array_keys($conditions)),
                'location' => $faker->optional()->randomElement($locations),
                'acquisition_date' => $acquisitionDate ? Carbon::instance($acquisitionDate)->format('Y-m-d') : null,
                'price' => $faker->optional()->randomFloat(2, 5, 200),
                'supplier' => $faker->optional()->randomElement($suppliers),
                'status' => $faker->randomElement(array_keys($statuses)),
                'circulation_count' => $faker->numberBetween(0, 50),
                'last_inventory_date' => $lastInventoryDate ? Carbon::instance($lastInventoryDate)->format('Y-m-d') : null,
                'notes' => $faker->optional()->paragraph(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        foreach (array_chunk($vinylCopies, 50) as $chunk) {
            DB::table('vinyl_copies')->insert($chunk);
        }
    }
}
