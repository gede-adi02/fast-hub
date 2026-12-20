<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        DB::statement(<<<'SQL'
            CREATE OR REPLACE VIEW `v_event_availability` AS
            SELECT
                e.`id`,
                e.`orkemas_id`,
                e.`created_by`,
                e.`title`,
                e.`description`,
                e.`event_date`,
                e.`location`,
                e.`quota`,
                e.`status`,
                e.`created_at`,
                COUNT(er.`id`) AS `confirmed_count`,
                GREATEST(0, CAST(e.`quota` AS SIGNED) - CAST(COUNT(er.`id`) AS SIGNED)) AS `available_seats`
            FROM `events` e
            LEFT JOIN `event_registrations` er
                ON er.`event_id` = e.`id`
                AND er.`status` = 'CONFIRMED'
            GROUP BY
                e.`id`,
                e.`orkemas_id`,
                e.`created_by`,
                e.`title`,
                e.`description`,
                e.`event_date`,
                e.`location`,
                e.`quota`,
                e.`status`,
                e.`created_at`
        SQL);
    }

    public function down(): void
    {
        if (! in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        DB::statement('DROP VIEW IF EXISTS `v_event_availability`');
    }
};
