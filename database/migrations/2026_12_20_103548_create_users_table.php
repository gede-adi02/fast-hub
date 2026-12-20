<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->increments('id');
            $table->string('nim', 20)->nullable()->unique('uq_users_nim');
            $table->string('full_name', 100);
            $table->string('email', 100)->unique('uq_users_email');
            $table->string('password_hash', 255);
            $table->string('study_program', 100)->nullable();
            $table->enum('role', ['USER', 'ADMIN']);
            $table->boolean('is_active')->default(true);
            $table->dateTime('created_at')->useCurrent();
        });

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement(<<<'SQL'
                ALTER TABLE `users`
                ADD CONSTRAINT `chk_users_user_fields`
                CHECK (
                    `role` = 'ADMIN'
                    OR (
                        `role` = 'USER'
                        AND `nim` IS NOT NULL
                        AND TRIM(`nim`) <> ''
                        AND `study_program` IS NOT NULL
                        AND TRIM(`study_program`) <> ''
                    )
                )
            SQL);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
