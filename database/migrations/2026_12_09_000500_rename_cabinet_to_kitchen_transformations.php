<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** "Cabinet Transformations" becomes "Kitchen Transformations". The title changes only if the owner hasn't edited it. */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('services')->where('slug', 'kitchen-transformations')->exists()) {
            return;
        }
        DB::table('services')->where('slug', 'cabinet-transformations')->update(['slug' => 'kitchen-transformations']);
        DB::table('services')->where('slug', 'kitchen-transformations')->where('title', 'Cabinet Transformations')->update(['title' => 'Kitchen Transformations']);
    }

    public function down(): void
    {
        DB::table('services')->where('slug', 'kitchen-transformations')->update(['slug' => 'cabinet-transformations']);
        DB::table('services')->where('slug', 'cabinet-transformations')->where('title', 'Kitchen Transformations')->update(['title' => 'Cabinet Transformations']);
    }
};
