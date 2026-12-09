<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->json('answers')->nullable()->after('description');        // guided options: {question_key: option_key|[...]}
            $table->json('measurements')->nullable()->after('dimensions');    // {width_in, height_in, unsure}
            $table->json('liked_asset_ids')->nullable()->after('timing');     // portfolio photos the customer liked
        });
        Schema::table('attachments', function (Blueprint $table) {
            $table->string('note', 500)->nullable()->after('original_name');
            $table->boolean('marked_up')->default(false)->after('note');
        });
        Schema::table('services', function (Blueprint $table) {
            $table->string('card_image', 200)->nullable()->after('summary'); // base path of a portfolio image
        });
    }

    public function down(): void
    {
        Schema::table('services', fn (Blueprint $t) => $t->dropColumn('card_image'));
        Schema::table('attachments', fn (Blueprint $t) => $t->dropColumn(['note', 'marked_up']));
        Schema::table('leads', fn (Blueprint $t) => $t->dropColumn(['answers', 'measurements', 'liked_asset_ids']));
    }
};
