<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('page_builder_form_submissions')) {
            Schema::table('page_builder_form_submissions', function (Blueprint $table) {
                if (!Schema::hasColumn('page_builder_form_submissions', 'page_id')) {
                    $table->unsignedBigInteger('page_id')->nullable()->index()->after('id');
                }
                if (!Schema::hasColumn('page_builder_form_submissions', 'block_path')) {
                    $table->string('block_path')->nullable()->index()->after('page_id');
                }
                if (!Schema::hasColumn('page_builder_form_submissions', 'ip')) {
                    $table->ipAddress('ip')->nullable()->after('block_path');
                }
                if (!Schema::hasColumn('page_builder_form_submissions', 'user_agent')) {
                    $table->text('user_agent')->nullable()->after('ip');
                }
                if (!Schema::hasColumn('page_builder_form_submissions', 'user_id')) {
                    $table->unsignedBigInteger('user_id')->nullable()->index()->after('user_agent');
                }
                if (!Schema::hasColumn('page_builder_form_submissions', 'status')) {
                    $table->string('status')->default('new')->after('user_id');
                }
                if (!Schema::hasColumn('page_builder_form_submissions', 'notes')) {
                    $table->text('notes')->nullable()->after('status');
                }
            });
        }
    }

    public function down(): void
    {
        // Intentionally left blank
    }
};