<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Faker\Factory as Faker;

class MaintenancesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure we have vinyl copies and users to reference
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

        // Maintenance types in French
        $maintenanceTypes = [
            'nettoyage' => 'Nettoyage de base',
            'réparation_légère' => 'Réparation légère',
            'réparation_majeure' => 'Réparation majeure',
            'restauration' => 'Restauration complète',
            'expertise' => 'Expertise technique'
        ];

        // Maintenance statuses in French
        $maintenanceStatuses = [
            'planifié' => 'planned',
            'en_cours' => 'in_progress',
            'terminé' => 'completed',
            'annulé' => 'cancelled'
        ];

        $maintenances = [];

        // Générer 100 enregistrements de maintenance
        for ($i = 0; $i < 100; $i++) {
            $startDate = $faker->dateTimeBetween('-2 years', 'now');
            $endDate = $faker->optional(0.7)->dateTimeBetween($startDate, '+3 months');
            $status = $faker->randomElement(array_keys($maintenanceStatuses));

            // Adjust end date logic based on status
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
        }

        // Insérer les données par lots pour éviter les problèmes de mémoire
        foreach (array_chunk($maintenances, 50) as $chunk) {
            DB::table('maintenances')->insert($chunk);
        }
    }
}
