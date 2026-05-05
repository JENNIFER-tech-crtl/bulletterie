<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dateTime('published_at')->nullable();
            $table->dateTime('published_until')->nullable();
        });

        Schema::table('ticket_types', function (Blueprint $table) {
            $table->decimal('promo_price', 10, 2)->nullable();
            $table->dateTime('promo_start')->nullable();
            $table->dateTime('promo_end')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['published_at', 'published_until']);
        });

        Schema::table('ticket_types', function (Blueprint $table) {
            $table->dropColumn(['promo_price', 'promo_start', 'promo_end']);
        });
    }
};
