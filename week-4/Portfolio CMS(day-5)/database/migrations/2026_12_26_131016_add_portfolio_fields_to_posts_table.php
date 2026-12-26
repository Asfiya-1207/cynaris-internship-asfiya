<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('category')->default('Other');
            $table->string('live_url')->nullable();
            $table->string('github_url')->nullable();
            $table->string('status')->default('draft');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn([
                'category',
                'live_url',
                'github_url',
                'status',
            ]);
        });
    }
};