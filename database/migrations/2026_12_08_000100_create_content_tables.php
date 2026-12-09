<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('summary', 300);
            $table->text('body');
            $table->json('inclusions')->nullable();
            $table->json('exclusions')->nullable();
            $table->unsignedBigInteger('starting_price_cents')->nullable();
            $table->boolean('price_published')->default(false);
            $table->boolean('featured')->default(false);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->boolean('published')->default(false);
            $table->timestamps();
        });

        Schema::create('portfolio_projects', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('summary', 300);
            $table->text('scope_text');
            $table->string('year', 20)->nullable();
            $table->string('category', 60)->index();
            $table->boolean('is_personal_project')->default(false);
            $table->boolean('consent_on_file')->default(false);
            $table->boolean('featured')->default(false);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->boolean('published')->default(false);
            $table->timestamps();
        });

        Schema::create('portfolio_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('portfolio_project_id')->constrained()->cascadeOnDelete();
            $table->string('base_path');            // e.g. images/portfolio/kitchen-hero (sizes appended)
            $table->string('alt_text', 250);
            $table->string('caption', 250)->nullable();
            $table->string('role', 20)->default('detail'); // cover | before | after | detail | process
            $table->string('pair_key', 40)->nullable();    // links a before with its after
            $table->boolean('aligned')->default(false);      // true only when both shots share an angle: enables the slider
            $table->unsignedSmallInteger('width')->nullable();
            $table->unsignedSmallInteger('height')->nullable();
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('service_areas', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('tier', 20); // primary | selective | approval
            $table->unsignedSmallInteger('sort')->default(0);
            $table->boolean('published')->default(true);
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->text('answer');
            $table->unsignedSmallInteger('sort')->default(0);
            $table->boolean('published')->default(false);
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->json('value')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('service_areas');
        Schema::dropIfExists('portfolio_assets');
        Schema::dropIfExists('portfolio_projects');
        Schema::dropIfExists('services');
    }
};
