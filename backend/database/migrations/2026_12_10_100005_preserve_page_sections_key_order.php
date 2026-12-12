<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * MySQL's native JSON type re-orders object keys (by length, then bytes), which
 * scrambles the authored order of page sections in the CMS editor. Store them as
 * text — the Eloquent 'array' cast handles encoding — so editor order is preserved.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->longText('sections')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->json('sections')->nullable()->change();
        });
    }
};
