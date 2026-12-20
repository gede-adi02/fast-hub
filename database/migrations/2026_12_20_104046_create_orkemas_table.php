<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orkemas', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->increments('id');
            $table->string('name', 100);
            $table->string('abbreviation', 20)->unique('uq_orkemas_abbreviation');
            $table->enum('type', ['BEM', 'BPM', 'HMJ', 'UKM']);
            $table->text('description')->nullable();
            $table->string('logo_url', 255)->nullable();
            $table->string('contact_email', 100)->nullable();
            $table->boolean('is_active')->default(true);

            $table->index(['type', 'is_active'], 'idx_orkemas_type_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orkemas');
    }
};
