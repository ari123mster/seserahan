<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weddings', function (Blueprint $table) {
            $table->id();
            $table->string('groom', 60);
            $table->string('bride', 60);
            $table->timestamps();
        });

        // The app is for one wedding, so the table always holds exactly this one row.
        // It starts with the names the owner gave; they are changed in the app at /pasangan/ubah.
        DB::table('weddings')->insert([
            'groom' => 'Ari Imam Bukhori',
            'bride' => 'Inggar Dian Armita',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('weddings');
    }
};
