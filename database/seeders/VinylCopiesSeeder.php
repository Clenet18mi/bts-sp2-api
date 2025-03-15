<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Faker\Factory as Faker;

class VinylCopiesSeeder extends SeederTemplate
{
    /**
     * Faker instance
     */
    protected $faker;

    /**
     * Statuses for vinyl copies
     */
    protected array $statuses = [
        'disponible' => 'disponible',
        'emprunté' => 'borrowed',
        'en_réparation' => 'under_repair',
        'perdu' => 'lost'
    ];

    /**
     * Conditions for vinyl copies
     */
    protected array $conditions = [
        'parfait' => 'mint',
        'presque_neuf' => 'near_mint',
        'très_bon' => 'very_good',
        'bon' => 'good',
        'passable' => 'fair',
        'mauvais' => 'poor'
    ];

    /**
     * Suppliers for vinyl copies
     */
    protected array $suppliers = [
        'Disquaire local',
        'Marché en ligne',
        'Collectionneur privé',
        'Vente aux enchères',
        'Distributeur de musique'
    ];

    /**
     * Locations for vinyl copies
     */
    protected array $locations = [
        'Rayon principal',
        'Réserve',
        'Vitrine',
        'Salle d\'exposition',
        'Entrepôt',
        'Bureau d\'archivage'
    ];

    private function getVinylCount() : int
    {
        $env = config('app.env_seed');

        switch ($env) {
            case 'light':
                return 2000;
            case 'full':
                return 35000;
            default:
                throw new \RuntimeException("Unsupported environment: {$env}");
        }
    }

    /**
     * Prepare the seeder by calculating total items
     */
    protected function prepare(): void
    {
        $this->faker = Faker::create('fr_FR');
        $vinylIds = DB::table('vinyls')->pluck('id');

        if ($vinylIds->isEmpty()) {
            $this->command->warn('Aucun disque vinyle trouvé. Veuillez d\'abord peupler la table des vinyls.');
            return;
        }

        $this->totalItems = $this->getVinylCount(); // Total number of vinyl copies to create
    }

    /**
     * Actual seeding logic
     */
    protected function seed(): void
    {
        $vinylIds = DB::table('vinyls')->pluck('id');
        $vinylCopies = [];

        for ($i = 0; $i < $this->totalItems; $i++) {
            $acquisitionDate = $this->faker->optional()->dateTimeBetween('-5 years', 'now');
            $lastInventoryDate = $acquisitionDate ? $this->faker->optional()->dateTimeBetween($acquisitionDate, 'now') : null;

            $vinylCopies[] = [
                'vinyl_id' => $this->faker->randomElement($vinylIds),
                'barcode' => $this->faker->unique()->ean13(),
                'physical_condition' => $this->faker->randomElement(array_keys($this->conditions)),
                'location' => $this->faker->optional()->randomElement($this->locations),
                'acquisition_date' => $acquisitionDate ? Carbon::instance($acquisitionDate)->format('Y-m-d') : null,
                'price' => $this->faker->optional()->randomFloat(2, 5, 200),
                'supplier' => $this->faker->optional()->randomElement($this->suppliers),
                'status' => $this->faker->randomElement(array_keys($this->statuses)),
                'circulation_count' => $this->faker->numberBetween(0, 50),
                'last_inventory_date' => $lastInventoryDate ? Carbon::instance($lastInventoryDate)->format('Y-m-d') : null,
                'notes' => $this->faker->optional()->paragraph(),
                'created_at' => now(),
                'updated_at' => now(),
            ];

            // Insert in batches to avoid memory issues
            if (($i + 1) % $this->batchSize === 0 || $i === $this->totalItems - 1) {
                $this->batchInsert('vinyl_copies', $vinylCopies, $this->batchSize);
                $vinylCopies = [];
                $this->advanceProgress(count($vinylCopies));
            }
        }
    }
}
