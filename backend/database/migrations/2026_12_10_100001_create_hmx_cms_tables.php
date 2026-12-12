<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('editor')->after('password'); // admin | editor | engineer
            $table->boolean('is_active')->default(true)->after('role');
            $table->timestamp('last_login_at')->nullable()->after('is_active');
        });

        // Key/value CMS settings (WhatsApp widget, company contact, SEO defaults).
        Schema::create('global_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->text('value')->nullable();
            $table->string('type', 20)->default('string'); // string | text | bool | email | phone | url | json
            $table->string('group', 50)->default('general'); // company | whatsapp | seo | notifications
            $table->string('label', 150);
            $table->string('help', 255)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Polymorphic media: hero images, galleries, OG images, PDFs / datasheets.
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->nullableMorphs('mediable');
            $table->string('collection', 40)->default('gallery'); // hero | gallery | og | checklist | datasheet
            $table->string('kind', 20)->default('image'); // image | document
            $table->string('disk', 30)->default('public');
            $table->string('path');                         // primary file (WebP for images)
            $table->json('variants')->nullable();           // {"480": "…webp", "960": "…", "1600": "…"}
            $table->string('original_name')->nullable();
            $table->string('mime_type', 100);
            $table->unsignedInteger('size_bytes')->default(0);
            $table->unsignedSmallInteger('width')->nullable();
            $table->unsignedSmallInteger('height')->nullable();
            $table->string('alt', 255)->nullable();
            $table->string('caption', 255)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['mediable_type', 'mediable_id', 'collection', 'sort_order'], 'media_owner_collection_idx');
        });

        // The six public pages.
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();           // home | about | electrical-automation | …
            $table->string('route_path', 120)->unique();    // "/", "/about", …
            $table->string('nav_label', 60);
            $table->string('title', 150);                   // <h1>
            $table->string('eyebrow', 120)->nullable();
            $table->text('lead')->nullable();
            $table->longText('body')->nullable();           // HTMLPurifier-sanitised rich text
            $table->json('sections')->nullable();           // structured blocks per page (objective, vision, ports…)
            $table->string('meta_title', 70)->nullable();
            $table->string('meta_description', 170)->nullable();
            $table->string('canonical_url')->nullable();
            $table->boolean('robots_index')->default(true);
            $table->boolean('is_published')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('divisions', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('code', 10);                     // "01", "02", "03"
            $table->string('name', 120);
            $table->string('tagline', 200)->nullable();
            $table->text('summary');
            $table->string('page_slug', 80);                // landing page for this division
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('division_id')->constrained()->cascadeOnDelete();
            $table->string('slug', 120)->unique();
            $table->string('name', 150);
            $table->string('system_group', 80)->nullable(); // "Wheel House", "Engine Room", "Switchboards"…
            $table->text('summary');
            $table->longText('body')->nullable();
            $table->json('scope')->nullable();              // bullet list of scope items
            $table->json('standards')->nullable();          // ["MEPC 108", "SOLAS"…]
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('meta_title', 70)->nullable();
            $table->string('meta_description', 170)->nullable();
            $table->timestamps();

            $table->index(['division_id', 'is_active', 'sort_order']);
        });

        Schema::create('compliance_standards', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();           // AMSA, USCG, PARIS-MOU, PSC, ISM, MEPC-108
            $table->string('name', 150);
            $table->text('description');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('workflow_steps', function (Blueprint $table) {
            $table->id();
            $table->string('number', 4);                    // "01"
            $table->string('title', 80);
            $table->text('description');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workflow_steps');
        Schema::dropIfExists('compliance_standards');
        Schema::dropIfExists('services');
        Schema::dropIfExists('divisions');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('media');
        Schema::dropIfExists('global_settings');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'is_active', 'last_login_at']);
        });
    }
};
