<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('display_name');
            $table->string('source', 40)->default('web');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('email')->nullable()->index();
            $table->string('phone_e164', 20)->nullable()->index();
            $table->string('preferred_channel', 20)->default('email'); // email | phone | text
            $table->timestamps();
            $table->softDeletes();
        });

        // Append-only consent history: the latest row per (contact, channel, scope) wins.
        Schema::create('contact_consents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_id')->constrained()->cascadeOnDelete();
            $table->string('channel', 20);   // email | sms | phone
            $table->string('scope', 20);     // transactional | marketing
            $table->boolean('granted');
            $table->string('source', 60);    // e.g. web_inquiry_form
            $table->string('wording_version', 20);
            $table->string('ip_hash', 64)->nullable();
            $table->timestamp('captured_at');
            $table->index(['contact_id', 'channel', 'scope']);
        });

        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('reference_no', 20)->unique();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('contact_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->string('zip', 10)->index();
            $table->string('city', 80)->nullable();
            $table->text('description');
            $table->string('dimensions', 500)->nullable();
            $table->string('desired_finish', 120)->nullable();
            $table->string('existing_conditions', 500)->nullable();
            $table->string('budget_band', 30)->nullable();
            $table->string('timing', 30)->nullable();
            $table->string('status', 30)->default('new')->index();
            $table->smallInteger('score')->nullable();
            $table->string('score_override_reason', 300)->nullable();
            $table->string('dedupe_hash', 64)->index();
            $table->string('ip_hash', 64)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('lead_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->string('from_status', 30)->nullable();
            $table->string('to_status', 30);
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('reason', 300)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->morphs('owner');
            $table->string('disk', 20)->default('local');
            $table->string('path');
            $table->string('original_name', 200);
            $table->string('mime', 60);
            $table->unsignedInteger('bytes');
            $table->string('sha256', 64)->index();
            $table->boolean('metadata_stripped')->default(false);
            $table->timestamps();
        });

        Schema::create('audit_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 60);
            $table->string('entity_type', 60);
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->uuid('correlation_id')->nullable()->index();
            $table->json('details')->nullable(); // redacted
            $table->timestamp('created_at')->useCurrent();
            $table->index(['entity_type', 'entity_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_events');
        Schema::dropIfExists('attachments');
        Schema::dropIfExists('lead_events');
        Schema::dropIfExists('leads');
        Schema::dropIfExists('contact_consents');
        Schema::dropIfExists('contacts');
        Schema::dropIfExists('customers');
    }
};
