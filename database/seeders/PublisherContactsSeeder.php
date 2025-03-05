<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class PublisherContactsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure we have publishers to reference
        $publisherIds = DB::table('publishers')->pluck('id');

        if ($publisherIds->isEmpty()) {
            $this->command->warn('Aucun éditeur trouvé. Veuillez d\'abord peupler la table des éditeurs.');
            return;
        }

        $faker = Faker::create('fr_FR');

        $contactTypes = [
            'téléphone',
            'email',
            'fax',
            'mobile',
            'standard'
        ];

        $publisherContacts = [];

        foreach ($publisherIds as $publisherId) {
            // 1-3 contacts per publisher
            $contactCount = $faker->numberBetween(1, 3);

            for ($i = 0; $i < $contactCount; $i++) {
                $contactType = $faker->randomElement($contactTypes);

                $publisherContacts[] = [
                    'publisher_id' => $publisherId,
                    'contact_type' => $contactType,
                    'value' => $contactType === 'email'
                        ? $faker->companyEmail()
                        : $faker->phoneNumber(),
                    'is_primary' => $i === 0, // First contact is primary
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        // Insert in chunks
        foreach (array_chunk($publisherContacts, 100) as $chunk) {
            DB::table('publisher_contacts')->insert($chunk);
        }
    }
}
