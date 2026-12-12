<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Role "Other" submits a general enquiry with no vessel / port-call details.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->string('vessel_name', 120)->nullable()->change();
            $table->string('port_of_call', 120)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->string('vessel_name', 120)->nullable(false)->default('')->change();
            $table->string('port_of_call', 120)->nullable(false)->default('')->change();
        });
    }
};
