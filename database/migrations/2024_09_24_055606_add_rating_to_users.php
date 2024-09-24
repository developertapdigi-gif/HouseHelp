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
        Schema::table('users', function (Blueprint $table) {
            $table->decimal('over_all_rating',10,2)->after('logo')->nullable();
            $table->integer('skill_category_id')->after('logo')->nullable();
            $table->integer('badge_id')->after('logo')->comment('experiance level')->nullable();
            $table->integer('completed_jobs')->after('logo')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
