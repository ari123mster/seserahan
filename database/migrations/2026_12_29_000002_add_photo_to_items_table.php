<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            // An uploaded photo (path on the public disk) wins over a pasted image link when both are set.
            $table->string('photo_path')->nullable()->after('tiktok_url');
            $table->string('photo_url', 2048)->nullable()->after('photo_path');
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn(['photo_path', 'photo_url']);
        });
    }
};
