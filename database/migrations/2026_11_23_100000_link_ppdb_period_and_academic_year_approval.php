<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('academic_years', function (Blueprint $table) {
            $table->timestamp('approved_at')->nullable();
        });
        Schema::table('ppdb_settings', function (Blueprint $table) {
            $table->foreignId('academic_year_id')->nullable()->constrained()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('ppdb_settings', fn (Blueprint $table) => $table->dropConstrainedForeignId('academic_year_id'));
        Schema::table('academic_years', fn (Blueprint $table) => $table->dropColumn('approved_at'));
    }
};
