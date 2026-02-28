<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('categories')) {
            Schema::table('categories', function (Blueprint $table) {
                if (!Schema::hasColumn('categories', 'name')) {
                    $table->string('name')->unique()->after('id');
                }
                if (!Schema::hasColumn('categories', 'slug')) {
                    $table->string('slug')->unique()->nullable()->after('name');
                }
                if (!Schema::hasColumn('categories', 'description')) {
                    $table->text('description')->nullable()->after('slug');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('categories')) {
            Schema::table('categories', function (Blueprint $table) {
                if (Schema::hasColumn('categories', 'description')) {
                    $table->dropColumn('description');
                }
                if (Schema::hasColumn('categories', 'slug')) {
                    $table->dropColumn('slug');
                }
                if (Schema::hasColumn('categories', 'name')) {
                    $table->dropColumn('name');
                }
            });
        }
    }
};
