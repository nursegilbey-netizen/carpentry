<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_areas', fn (Blueprint $t) => $t->json('zips')->nullable()->after('tier'));
    }

    public function down(): void
    {
        Schema::table('service_areas', fn (Blueprint $t) => $t->dropColumn('zips'));
    }
};
