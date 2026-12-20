<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orkemas_members', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->unsignedInteger('orkemas_id');
            $table->string('position', 100);
            $table->string('period_year', 20);
            $table->enum('status', ['ACTIVE', 'INACTIVE'])->default('ACTIVE');

            $table->unique(
                ['user_id', 'orkemas_id', 'period_year'],
                'uq_orkemas_members_user_orkemas_period'
            );
            $table->index(
                ['orkemas_id', 'status', 'period_year'],
                'idx_orkemas_members_orkemas_status_period'
            );

            $table->foreign('user_id', 'fk_orkemas_members_user_id')
                ->references('id')->on('users')
                ->onDelete('restrict')->onUpdate('restrict');

            $table->foreign('orkemas_id', 'fk_orkemas_members_orkemas_id')
                ->references('id')->on('orkemas')
                ->onDelete('cascade')->onUpdate('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orkemas_members');
    }
};
