<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aspirations', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->unsignedInteger('responded_by')->nullable();
            $table->unsignedInteger('orkemas_id')->nullable();
            $table->string('subject', 150);
            $table->text('message');
            $table->enum('status', ['PENDING', 'IN_REVIEW', 'RESOLVED'])->default('PENDING');
            $table->text('admin_response')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('responded_at')->nullable();

            $table->index(['status', 'created_at'], 'idx_aspirations_status_created');

            $table->foreign('user_id', 'fk_aspirations_user_id')
                ->references('id')->on('users')
                ->onDelete('restrict')->onUpdate('restrict');

            $table->foreign('responded_by', 'fk_aspirations_responded_by')
                ->references('id')->on('users')
                ->onDelete('restrict')->onUpdate('restrict');

            $table->foreign('orkemas_id', 'fk_aspirations_orkemas_id')
                ->references('id')->on('orkemas')
                ->onDelete('set null')->onUpdate('restrict');
        });

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement(<<<'SQL'
                ALTER TABLE `aspirations`
                ADD CONSTRAINT `chk_aspirations_resolved_response`
                CHECK (
                    `status` <> 'RESOLVED'
                    OR (
                        `admin_response` IS NOT NULL
                        AND TRIM(`admin_response`) <> ''
                        AND `responded_at` IS NOT NULL
                    )
                )
            SQL);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('aspirations');
    }
};
