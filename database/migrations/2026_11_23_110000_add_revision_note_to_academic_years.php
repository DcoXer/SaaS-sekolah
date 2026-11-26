<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('academic_years', fn (Blueprint $table) => $table->text('revision_note')->nullable());
    }

    public function down(): void
    {
        Schema::table('academic_years', fn (Blueprint $table) => $table->dropColumn('revision_note'));
    }
};
