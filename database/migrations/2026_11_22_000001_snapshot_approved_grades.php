<?php

use App\Models\ReportCard;
use App\Services\ReportCardService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('report_cards', fn (Blueprint $table) => $table->json('grade_snapshot')->nullable());
        $service = app(ReportCardService::class);
        ReportCard::where('status', 'approved')->eachById(function (ReportCard $card) use ($service) {
            $card->updateQuietly(['grade_snapshot' => $service->reportData($card)]);
        });
    }

    public function down(): void
    {
        Schema::table('report_cards', fn (Blueprint $table) => $table->dropColumn('grade_snapshot'));
    }
};
