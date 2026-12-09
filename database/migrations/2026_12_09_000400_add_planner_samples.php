<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portfolio_assets', function (Blueprint $table) {
            $table->boolean('show_in_planner')->default(false)->after('aligned');
            $table->unsignedSmallInteger('planner_sort')->default(0)->after('show_in_planner');
        });
    }

    public function down(): void
    {
        Schema::table('portfolio_assets', fn (Blueprint $t) => $t->dropColumn(['show_in_planner', 'planner_sort']));
    }
};
