<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Faker\Factory as Faker;

class MaintenancesSeeder extends SeederTemplate
{
    protected function prepare(): void
    {
        $this->totalItems = 600;
    }

    protected function seed(): void
    {
        $vinylCopyIds = DB::table('vinyl_copies')->pluck('id');
        $userIds = DB::table('users')->pluck('id');

        if ($vinylCopyIds->isEmpty()) {
            $this->command->warn('Aucune copie de vinyle trouvée. Veuillez d\'abord peupler la table des copies de vinyles.');
            return;
        }

        if ($userIds->isEmpty()) {
            $this->command->warn('Aucun utilisateur trouvé. Veuillez d\'abord peupler la table des utilisateurs.');
            return;
        }

        $faker = Faker::create('fr_FR');

        $maintenanceTypes = [
            'nettoyage' => 'Nettoyage de base',
            'réparation_légère' => 'Réparation légère',
            'réparation_majeure' => 'Réparation majeure',
            'restauration' => 'Restauration complète',
            'expertise' => 'Expertise technique'
        ];

        $maintenanceStatuses = [
            'planifié' => 'planned',
            'en_cours' => 'in_progress',
            'terminé' => 'completed',
            'annulé' => 'cancelled'
        ];

        $maintenances = [];

        for ($i = 0; $i < $this->totalItems; $i++) {
            $startDate = $faker->dateTimeBetween('-2 years', 'now');
            $endDate = $faker->optional(0.7)->dateTimeBetween($startDate, '+3 months');
            $status = $faker->randomElement(array_keys($maintenanceStatuses));

            if ($status === 'planifié') {
                $endDate = null;
            }

            $maintenances[] = [
                'copy_id' => $faker->randomElement($vinylCopyIds),
                'type' => $faker->randomElement(array_keys($maintenanceTypes)),
                'start_date' => Carbon::instance($startDate)->format('Y-m-d'),
                'end_date' => $endDate ? Carbon::instance($endDate)->format('Y-m-d') : null,
                'status' => $status,
                'description' => $faker->optional(0.8)->paragraph(),
                'cost' => $faker->optional(0.7)->randomFloat(2, 10, 500),
                'performed_by_user_id' => $faker->randomElement($userIds),
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (($i + 1) % $this->batchSize === 0 || $i === $this->totalItems - 1) {
                $this->batchInsert('maintenances', $maintenances);
                $maintenances = [];
            }
        }
    }
}
