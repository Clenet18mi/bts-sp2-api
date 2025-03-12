<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class PublisherContactsSeeder extends SeederTemplate
{
    protected function prepare(): void
    {
        $publisherIds = DB::table('publishers')->pluck('id');
        $this->totalItems = $publisherIds->count(); // Count the number of publishers
    }

    protected function seed(): void
    {
        $publisherIds = DB::table('publishers')->pluck('id');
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

        foreach (array_chunk($publisherContacts, 100) as $chunk) {
            $this->batchInsert('publisher_contacts', $chunk);
        }
    }
}
