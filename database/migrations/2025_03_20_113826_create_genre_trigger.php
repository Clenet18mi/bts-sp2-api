<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Trigger pour l'insertion
        DB::unprepared('
            CREATE TRIGGER after_vinyl_genre_insert
            AFTER INSERT ON vinyl_genres
            FOR EACH ROW
            BEGIN
                UPDATE genres
                SET vinyl_count = (
                    SELECT COUNT(*)
                    FROM vinyl_genres
                    WHERE genre_id = NEW.genre_id
                )
                WHERE id = NEW.genre_id;
            END
        ');

        // Trigger pour la suppression
        DB::unprepared('
            CREATE TRIGGER after_vinyl_genre_delete
            AFTER DELETE ON vinyl_genres
            FOR EACH ROW
            BEGIN
                UPDATE genres
                SET vinyl_count = (
                    SELECT COUNT(*)
                    FROM vinyl_genres
                    WHERE genre_id = OLD.genre_id
                )
                WHERE id = OLD.genre_id;
            END
        ');

        // Trigger pour la mise à jour
        DB::unprepared('
            CREATE TRIGGER after_vinyl_genre_update
            AFTER UPDATE ON vinyl_genres
            FOR EACH ROW
            BEGIN
                -- Mettre à jour le compteur pour l\'ancien genre si le genre a changé
                IF OLD.genre_id != NEW.genre_id THEN
                    UPDATE genres
                    SET vinyl_count = (
                        SELECT COUNT(*)
                        FROM vinyl_genres
                        WHERE genre_id = OLD.genre_id
                    )
                    WHERE id = OLD.genre_id;
                END IF;

                -- Mettre à jour le compteur pour le nouveau genre
                UPDATE genres
                SET vinyl_count = (
                    SELECT COUNT(*)
                    FROM vinyl_genres
                    WHERE genre_id = NEW.genre_id
                )
                WHERE id = NEW.genre_id;
            END
        ');

        // Initialiser les compteurs pour toutes les données existantes
        DB::statement('
            UPDATE genres g
            SET vinyl_count = (
                SELECT COUNT(*)
                FROM vinyl_genres vg
                WHERE vg.genre_id = g.id
            )
        ');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Supprimer les triggers
        DB::unprepared('DROP TRIGGER IF EXISTS after_vinyl_genre_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS after_vinyl_genre_delete');
        DB::unprepared('DROP TRIGGER IF EXISTS after_vinyl_genre_update');

        // Réinitialiser la colonne vinyl_count à 0
        DB::statement('UPDATE genres SET vinyl_count = 0');
    }
};
