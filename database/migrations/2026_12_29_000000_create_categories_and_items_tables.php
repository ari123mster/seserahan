<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('section', 16)->index();
            $table->string('name', 80);
            $table->timestamps();
        });

        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('brand', 120)->nullable();
            $table->boolean('is_checked')->default(false);
            $table->string('shopee_url', 2048)->nullable();
            $table->string('tiktok_url', 2048)->nullable();
            // Whole rupiah. Null means "not filled in yet", which the list shows as a dash, not as Rp0.
            $table->unsignedBigInteger('budget')->nullable();
            $table->unsignedBigInteger('actual')->nullable();
            $table->string('buy_time', 8)->nullable();
            $table->string('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
        Schema::dropIfExists('categories');
    }
};
