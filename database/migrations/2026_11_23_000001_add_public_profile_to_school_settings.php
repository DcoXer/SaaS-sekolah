<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_settings', function (Blueprint $table) {
            $table->string('about_photo')->nullable();
            $table->unsignedSmallInteger('founded_year')->nullable();
            $table->string('profile_badge', 100)->nullable();
        });

        // Preserve the public profile previously displayed for existing schools.
        DB::table('school_settings')->update([
            'founded_year' => 1985,
            'profile_badge' => 'Madrasah Ibtidaiyah · Terakreditasi A',
        ]);
    }

    public function down(): void
    {
        Schema::table('school_settings', function (Blueprint $table) {
            $table->dropColumn(['about_photo', 'founded_year', 'profile_badge']);
        });
    }
};
