<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->increments('id');
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('orkemas_id')->nullable();
            $table->unsignedInteger('category_id');
            $table->string('title', 200);
            $table->text('content');
            $table->string('attachment_url', 255)->nullable();
            $table->enum('status', ['DRAFT', 'PUBLISHED', 'ARCHIVED'])->default('DRAFT');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('published_at')->nullable();

            $table->index(['status', 'published_at'], 'idx_announcements_status_published');
            $table->index(['category_id', 'status'], 'idx_announcements_category_status');

            $table->foreign('created_by', 'fk_announcements_created_by')
                ->references('id')->on('users')
                ->onDelete('restrict')->onUpdate('restrict');

            $table->foreign('orkemas_id', 'fk_announcements_orkemas_id')
                ->references('id')->on('orkemas')
                ->onDelete('set null')->onUpdate('restrict');

            $table->foreign('category_id', 'fk_announcements_category_id')
                ->references('id')->on('categories')
                ->onDelete('restrict')->onUpdate('restrict');
        });

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement(<<<'SQL'
                ALTER TABLE `announcements`
                ADD CONSTRAINT `chk_announcements_published_at`
                CHECK (
                    `status` = 'DRAFT' OR `published_at` IS NOT NULL
                )
            SQL);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
