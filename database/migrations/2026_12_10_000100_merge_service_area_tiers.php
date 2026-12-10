<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** One list of service areas instead of "first priority" and "selectively", plus more communities within about 45 minutes. */
return new class extends Migration
{
    public const NEW_AREAS = [
        ['Hampton', ['30228']],
        ['Jonesboro & Lake Spivey', ['30236']],
        ['Jackson & Lake Jackson', ['30233']],
        ['Decatur & Druid Hills', ['30030', '30033', '30307']],
        ['Intown Atlanta (Virginia-Highland, Morningside, Inman Park, Grant Park)', ['30306', '30307', '30312']],
        ['Buckhead', ['30305', '30327']],
        ['Brookhaven', ['30319']],
    ];

    public function up(): void
    {
        DB::table('service_areas')->where('tier', 'selective')->update(['tier' => 'primary']);
        // FAQ answer, only if the owner hasn't reworded it
        DB::table('faqs')->where('answer', 'McDonough, Ola, Stockbridge, Eagles Landing and Locust Grove first; Fayetteville, Peachtree City, Senoia and Tyrone selectively. Projects farther into the Atlanta area are considered case by case.')
            ->update(['answer' => "Henry County and communities within about 45 minutes of McDonough, including Fayetteville, Peachtree City, Senoia, Tyrone, Decatur, intown Atlanta and Buckhead. The full list is on the Service areas page. If you're nearby but not listed, ask.", 'updated_at' => now()]);
        $sort = (int) DB::table('service_areas')->max('sort');
        foreach (self::NEW_AREAS as [$name, $zips]) {
            if (DB::table('service_areas')->where('name', $name)->exists()) {
                continue;
            }
            DB::table('service_areas')->insert(['name' => $name, 'tier' => 'primary', 'zips' => json_encode($zips),
                'sort' => ++$sort, 'published' => true, 'created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        DB::table('service_areas')->whereIn('name', array_column(self::NEW_AREAS, 0))->delete();
    }
};
