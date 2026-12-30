<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            // One of App\Enums\CategoryIcon; "kotak" is the plain hantaran box every list had before icons existed.
            $table->string('icon', 20)->default('kotak')->after('name');
        });

        // The lists that came with the spreadsheet get the icon that matches their name, so nobody has to set eight icons by hand.
        $byName = [
            'prayer' => 'sajadah',
            'toilet' => 'botol',
            'body' => 'losion',
            'skin' => 'serum',
            'make' => 'lipstik',
            'cloth' => 'baju',
            'under' => 'gantungan',
            'access' => 'perhiasan',
        ];

        foreach ($byName as $word => $icon) {
            DB::table('categories')->where('section', 'seserahan')->where('name', 'like', "%{$word}%")->update(['icon' => $icon]);
        }

        DB::table('categories')->where('section', 'mahar')->update(['icon' => 'cincin']);
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('icon');
        });
    }
};
