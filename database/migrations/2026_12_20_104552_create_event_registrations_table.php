<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_registrations', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->increments('id');
            $table->unsignedInteger('event_id');
            $table->unsignedInteger('user_id');
            $table->enum('status', ['PENDING', 'CONFIRMED', 'REJECTED', 'CANCELLED'])->default('PENDING');
            $table->dateTime('registered_at')->useCurrent();

            $table->unique(
                ['event_id', 'user_id'],
                'uq_event_registrations_event_user'
            );
            $table->index(
                ['event_id', 'status'],
                'idx_event_reg_event_status'
            );

            $table->foreign('event_id', 'fk_event_registrations_event_id')
                ->references('id')->on('events')
                ->onDelete('cascade')->onUpdate('restrict');

            $table->foreign('user_id', 'fk_event_registrations_user_id')
                ->references('id')->on('users')
                ->onDelete('restrict')->onUpdate('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_registrations');
    }
};
