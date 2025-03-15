<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Trigger après insertion
        DB::unprepared('
            CREATE TRIGGER after_review_insert
            AFTER INSERT ON reviews
            FOR EACH ROW
            BEGIN
                UPDATE vinyls
                SET avg_rating = (
                    SELECT IFNULL(AVG(rating), 0)
                    FROM reviews
                    WHERE vinyl_id = NEW.vinyl_id
                    AND is_approved = true
                    AND deleted_at IS NULL
                )
                WHERE id = NEW.vinyl_id;
            END
        ');

        // Trigger après mise à jour
        DB::unprepared('
            CREATE TRIGGER after_review_update
            AFTER UPDATE ON reviews
            FOR EACH ROW
            BEGIN
                IF OLD.rating != NEW.rating OR OLD.is_approved != NEW.is_approved OR
                   (OLD.deleted_at IS NULL AND NEW.deleted_at IS NOT NULL) OR
                   (OLD.deleted_at IS NOT NULL AND NEW.deleted_at IS NULL) THEN
                    UPDATE vinyls
                    SET avg_rating = (
                        SELECT IFNULL(AVG(rating), 0)
                        FROM reviews
                        WHERE vinyl_id = NEW.vinyl_id
                        AND is_approved = true
                        AND deleted_at IS NULL
                    )
                    WHERE id = NEW.vinyl_id;
                END IF;
            END
        ');

        // Trigger après suppression
        DB::unprepared('
            CREATE TRIGGER after_review_delete
            AFTER DELETE ON reviews
            FOR EACH ROW
            BEGIN
                UPDATE vinyls
                SET avg_rating = (
                    SELECT IFNULL(AVG(rating), 0)
                    FROM reviews
                    WHERE vinyl_id = OLD.vinyl_id
                    AND is_approved = true
                    AND deleted_at IS NULL
                )
                WHERE id = OLD.vinyl_id;
            END
        ');
    }

    public function down()
    {
        DB::unprepared('DROP TRIGGER IF EXISTS after_review_insert;');
        DB::unprepared('DROP TRIGGER IF EXISTS after_review_update;');
        DB::unprepared('DROP TRIGGER IF EXISTS after_review_delete;');
    }
};
