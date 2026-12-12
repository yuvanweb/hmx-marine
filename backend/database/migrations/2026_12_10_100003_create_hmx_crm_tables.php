<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Per-year counter for HMX-YYYY-XXXX ticket IDs (row-locked on issue).
        Schema::create('ticket_sequences', function (Blueprint $table) {
            $table->unsignedSmallInteger('year')->primary();
            $table->unsignedInteger('last_number')->default(0);
            $table->timestamps();
        });

        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_id', 20)->unique();      // HMX-2026-0015

            // Contact
            $table->string('contact_name', 120);
            $table->string('role', 30);                     // App\Enums\ClientRole
            $table->string('company', 150)->nullable();
            $table->string('email', 190);
            $table->string('phone', 30);

            // Vessel & port call
            $table->string('vessel_name', 120);
            $table->string('imo_number', 7)->nullable();    // 7 digits, checksum-validated
            $table->string('port_of_call', 120);
            $table->date('eta')->nullable();
            $table->string('urgency', 30)->default('standard'); // App\Enums\Urgency

            // Request
            $table->string('category', 120);
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->json('items')->nullable();              // RFQ cart from catalog: [{product_id, name, qty}]
            $table->text('message');
            $table->string('attachment_path')->nullable();  // private disk, randomised name
            $table->string('attachment_original_name')->nullable();
            $table->string('attachment_mime', 120)->nullable();

            // Pipeline
            $table->string('status', 30)->default('new_rfq'); // App\Enums\InquiryStatus
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('status_changed_at')->nullable();

            // Provenance
            $table->string('source', 40)->default('website'); // website | catalog | whatsapp | manual
            $table->string('source_page', 120)->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamp('client_notified_at')->nullable();
            $table->timestamp('team_notified_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'created_at']);
            $table->index(['urgency', 'status']);
            $table->index('vessel_name');
            $table->index('imo_number');
        });

        // Audit trail: status changes, internal notes, emails and WhatsApp dispatches.
        Schema::create('inquiry_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inquiry_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type', 30);                     // created | status_changed | note | email_sent | whatsapp_opened | assigned
            $table->string('from_status', 30)->nullable();
            $table->string('to_status', 30)->nullable();
            $table->text('note')->nullable();
            $table->boolean('client_notified')->default(false);
            $table->json('meta')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['inquiry_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inquiry_activities');
        Schema::dropIfExists('inquiries');
        Schema::dropIfExists('ticket_sequences');
    }
};
