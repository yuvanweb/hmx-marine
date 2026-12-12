<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            // in_service: repair / inspection / supply for trading vessels
            // newbuild:   shipyard design → commissioning (from the HMX shipbuilding brochure)
            $table->string('track', 20)->default('in_service')->after('division_id');
            $table->string('headline', 150)->nullable()->after('name');
            $table->index(['division_id', 'track', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropIndex(['division_id', 'track', 'sort_order']);
            $table->dropColumn(['track', 'headline']);
        });
    }
};
