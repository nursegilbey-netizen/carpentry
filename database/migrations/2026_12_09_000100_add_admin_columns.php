<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('staff')->after('email'); // owner | staff | customer (default deny)
            $table->text('app_authentication_secret')->nullable();
            $table->text('app_authentication_recovery_codes')->nullable();
        });

        Schema::create('lead_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('body');
            $table->timestamps();
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->timestamp('first_replied_at')->nullable()->after('status');
            $table->boolean('outside_service_area')->default(false)->after('zip');
        });
    }

    public function down(): void
    {
        Schema::table('leads', fn (Blueprint $t) => $t->dropColumn(['first_replied_at', 'outside_service_area']));
        Schema::dropIfExists('lead_notes');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role', 'app_authentication_secret', 'app_authentication_recovery_codes']));
    }
};
