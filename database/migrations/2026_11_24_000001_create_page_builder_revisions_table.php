<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('page_builder_revisions')) {
            return;
        }

        Schema::create('page_builder_revisions', function (Blueprint $table) {
            $table->id();
            $table->string('page_id')->index();
            $table->string('label');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedInteger('block_count')->default(0);
            $table->json('document');
            $table->json('settings')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Intentionally left blank — package data stays available.
    }
};
