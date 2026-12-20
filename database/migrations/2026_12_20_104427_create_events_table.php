<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->increments('id');
            $table->unsignedInteger('orkemas_id')->nullable();
            $table->unsignedInteger('created_by');
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->dateTime('event_date');
            $table->string('location', 150);
            $table->integer('quota');
            $table->enum('status', ['PUBLISHED', 'CLOSED'])->default('PUBLISHED');
            $table->dateTime('created_at')->useCurrent();

            $table->index(['status', 'event_date'], 'idx_events_status_date');

            $table->foreign('orkemas_id', 'fk_events_orkemas_id')
                ->references('id')->on('orkemas')
                ->onDelete('set null')->onUpdate('restrict');

            $table->foreign('created_by', 'fk_events_created_by')
                ->references('id')->on('users')
                ->onDelete('restrict')->onUpdate('restrict');
        });

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement(<<<'SQL'
                ALTER TABLE `events`
                ADD CONSTRAINT `chk_events_quota`
                CHECK (`quota` > 0)
            SQL);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
