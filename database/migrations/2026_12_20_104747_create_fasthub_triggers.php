<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Daftar nama trigger FASTHub.
     *
     * @var array<int, string>
     */
    private array $triggers = [
        'trg_users_bu_immutable_role',
        'trg_orkemas_members_bi_check_role',
        'trg_orkemas_members_bu_check_role',
        'trg_announcements_bi_check_role',
        'trg_announcements_bu_check_role',
        'trg_events_bi_check_role',
        'trg_events_bu_check_role',
        'trg_event_reg_bi_check',
        'trg_event_reg_bu_check',
        'trg_aspirations_bi_check',
        'trg_aspirations_bu_check',
    ];

    public function up(): void
    {
        if (! in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        $this->dropTriggers();

        DB::unprepared(<<<'SQL'
CREATE TRIGGER `trg_users_bu_immutable_role`
BEFORE UPDATE ON `users`
FOR EACH ROW
BEGIN
    IF NEW.`role` <> OLD.`role` THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Role akun bersifat tetap dan tidak dapat diubah.';
    END IF;
END
SQL);

        DB::unprepared(<<<'SQL'
CREATE TRIGGER `trg_orkemas_members_bi_check_role`
BEFORE INSERT ON `orkemas_members`
FOR EACH ROW
BEGIN
    DECLARE v_role VARCHAR(10);
    SET v_role = (SELECT `role` FROM `users` WHERE `id` = NEW.`user_id` LIMIT 1);
    IF v_role IS NOT NULL AND v_role <> 'USER' THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'user_id pada orkemas_members hanya boleh merujuk akun ber-role USER.';
    END IF;
END
SQL);

        DB::unprepared(<<<'SQL'
CREATE TRIGGER `trg_orkemas_members_bu_check_role`
BEFORE UPDATE ON `orkemas_members`
FOR EACH ROW
BEGIN
    DECLARE v_role VARCHAR(10);
    SET v_role = (SELECT `role` FROM `users` WHERE `id` = NEW.`user_id` LIMIT 1);
    IF v_role IS NOT NULL AND v_role <> 'USER' THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'user_id pada orkemas_members hanya boleh merujuk akun ber-role USER.';
    END IF;
END
SQL);

        DB::unprepared(<<<'SQL'
CREATE TRIGGER `trg_announcements_bi_check_role`
BEFORE INSERT ON `announcements`
FOR EACH ROW
BEGIN
    DECLARE v_role VARCHAR(10);
    SET v_role = (SELECT `role` FROM `users` WHERE `id` = NEW.`created_by` LIMIT 1);
    IF v_role IS NOT NULL AND v_role <> 'ADMIN' THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'created_by pada announcements hanya boleh merujuk akun ber-role ADMIN.';
    END IF;
END
SQL);

        DB::unprepared(<<<'SQL'
CREATE TRIGGER `trg_announcements_bu_check_role`
BEFORE UPDATE ON `announcements`
FOR EACH ROW
BEGIN
    DECLARE v_role VARCHAR(10);
    SET v_role = (SELECT `role` FROM `users` WHERE `id` = NEW.`created_by` LIMIT 1);
    IF v_role IS NOT NULL AND v_role <> 'ADMIN' THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'created_by pada announcements hanya boleh merujuk akun ber-role ADMIN.';
    END IF;

    IF NEW.`status` <> OLD.`status` THEN
        IF NOT (
            (OLD.`status` = 'DRAFT' AND NEW.`status` = 'PUBLISHED')
            OR (OLD.`status` = 'PUBLISHED' AND NEW.`status` = 'ARCHIVED')
        ) THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Transisi status pengumuman hanya boleh DRAFT -> PUBLISHED -> ARCHIVED.';
        END IF;
    END IF;
END
SQL);

        DB::unprepared(<<<'SQL'
CREATE TRIGGER `trg_events_bi_check_role`
BEFORE INSERT ON `events`
FOR EACH ROW
BEGIN
    DECLARE v_role VARCHAR(10);
    SET v_role = (SELECT `role` FROM `users` WHERE `id` = NEW.`created_by` LIMIT 1);
    IF v_role IS NOT NULL AND v_role <> 'ADMIN' THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'created_by pada events hanya boleh merujuk akun ber-role ADMIN.';
    END IF;
END
SQL);

        DB::unprepared(<<<'SQL'
CREATE TRIGGER `trg_events_bu_check_role`
BEFORE UPDATE ON `events`
FOR EACH ROW
BEGIN
    DECLARE v_role VARCHAR(10);
    DECLARE v_confirmed INT DEFAULT 0;

    SET v_role = (SELECT `role` FROM `users` WHERE `id` = NEW.`created_by` LIMIT 1);
    IF v_role IS NOT NULL AND v_role <> 'ADMIN' THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'created_by pada events hanya boleh merujuk akun ber-role ADMIN.';
    END IF;

    SET v_confirmed = (
        SELECT COUNT(*)
        FROM `event_registrations`
        WHERE `event_id` = NEW.`id` AND `status` = 'CONFIRMED'
    );
    IF NEW.`quota` < v_confirmed THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Kuota event tidak boleh lebih kecil dari jumlah pendaftar CONFIRMED.';
    END IF;
END
SQL);

        DB::unprepared(<<<'SQL'
CREATE TRIGGER `trg_event_reg_bi_check`
BEFORE INSERT ON `event_registrations`
FOR EACH ROW
BEGIN
    DECLARE v_role VARCHAR(10);
    DECLARE v_quota INT;
    DECLARE v_confirmed INT DEFAULT 0;

    SET v_role = (SELECT `role` FROM `users` WHERE `id` = NEW.`user_id` LIMIT 1);
    IF v_role IS NOT NULL AND v_role <> 'USER' THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'user_id pada event_registrations hanya boleh merujuk akun ber-role USER.';
    END IF;

    IF NEW.`status` = 'CONFIRMED' THEN
        SET v_quota = (SELECT `quota` FROM `events` WHERE `id` = NEW.`event_id` LIMIT 1);
        IF v_quota IS NOT NULL THEN
            SET v_confirmed = (
                SELECT COUNT(*)
                FROM `event_registrations`
                WHERE `event_id` = NEW.`event_id` AND `status` = 'CONFIRMED'
            );
            IF v_confirmed >= v_quota THEN
                SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'Kuota event sudah penuh; pendaftaran tidak dapat dikonfirmasi.';
            END IF;
        END IF;
    END IF;
END
SQL);

        DB::unprepared(<<<'SQL'
CREATE TRIGGER `trg_event_reg_bu_check`
BEFORE UPDATE ON `event_registrations`
FOR EACH ROW
BEGIN
    DECLARE v_role VARCHAR(10);
    DECLARE v_quota INT;
    DECLARE v_confirmed INT DEFAULT 0;

    SET v_role = (SELECT `role` FROM `users` WHERE `id` = NEW.`user_id` LIMIT 1);
    IF v_role IS NOT NULL AND v_role <> 'USER' THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'user_id pada event_registrations hanya boleh merujuk akun ber-role USER.';
    END IF;

    IF OLD.`status` = 'REJECTED' AND NEW.`status` <> 'REJECTED' THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Pendaftaran yang sudah REJECTED tidak dapat diubah atau diajukan ulang.';
    END IF;

    IF NEW.`status` = 'CONFIRMED'
        AND (OLD.`status` <> 'CONFIRMED' OR NEW.`event_id` <> OLD.`event_id`) THEN
        SET v_quota = (SELECT `quota` FROM `events` WHERE `id` = NEW.`event_id` LIMIT 1);
        IF v_quota IS NOT NULL THEN
            SET v_confirmed = (
                SELECT COUNT(*)
                FROM `event_registrations`
                WHERE `event_id` = NEW.`event_id` AND `status` = 'CONFIRMED'
            );
            IF v_confirmed >= v_quota THEN
                SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'Kuota event sudah penuh; pendaftaran tidak dapat dikonfirmasi.';
            END IF;
        END IF;
    END IF;
END
SQL);

        DB::unprepared(<<<'SQL'
CREATE TRIGGER `trg_aspirations_bi_check`
BEFORE INSERT ON `aspirations`
FOR EACH ROW
BEGIN
    DECLARE v_user_role VARCHAR(10);
    DECLARE v_admin_role VARCHAR(10);

    SET v_user_role = (SELECT `role` FROM `users` WHERE `id` = NEW.`user_id` LIMIT 1);
    IF v_user_role IS NOT NULL AND v_user_role <> 'USER' THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'user_id pada aspirations hanya boleh merujuk akun ber-role USER.';
    END IF;

    IF NEW.`responded_by` IS NOT NULL THEN
        SET v_admin_role = (SELECT `role` FROM `users` WHERE `id` = NEW.`responded_by` LIMIT 1);
        IF v_admin_role IS NOT NULL AND v_admin_role <> 'ADMIN' THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'responded_by pada aspirations hanya boleh merujuk akun ber-role ADMIN.';
        END IF;
    END IF;

    IF NEW.`status` = 'RESOLVED' AND NEW.`responded_by` IS NULL THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'responded_by wajib diisi ketika status aspirasi RESOLVED.';
    END IF;
END
SQL);

        DB::unprepared(<<<'SQL'
CREATE TRIGGER `trg_aspirations_bu_check`
BEFORE UPDATE ON `aspirations`
FOR EACH ROW
BEGIN
    DECLARE v_user_role VARCHAR(10);
    DECLARE v_admin_role VARCHAR(10);

    SET v_user_role = (SELECT `role` FROM `users` WHERE `id` = NEW.`user_id` LIMIT 1);
    IF v_user_role IS NOT NULL AND v_user_role <> 'USER' THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'user_id pada aspirations hanya boleh merujuk akun ber-role USER.';
    END IF;

    IF NEW.`responded_by` IS NOT NULL THEN
        SET v_admin_role = (SELECT `role` FROM `users` WHERE `id` = NEW.`responded_by` LIMIT 1);
        IF v_admin_role IS NOT NULL AND v_admin_role <> 'ADMIN' THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'responded_by pada aspirations hanya boleh merujuk akun ber-role ADMIN.';
        END IF;
    END IF;

    IF NEW.`status` = 'RESOLVED' AND NEW.`responded_by` IS NULL THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'responded_by wajib diisi ketika status aspirasi RESOLVED.';
    END IF;
END
SQL);
    }

    public function down(): void
    {
        if (! in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        $this->dropTriggers();
    }

    private function dropTriggers(): void
    {
        foreach ($this->triggers as $trigger) {
            DB::unprepared("DROP TRIGGER IF EXISTS `{$trigger}`");
        }
    }
};
