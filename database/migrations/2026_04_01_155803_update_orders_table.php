<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Check if user_id exists before adding
            if (!Schema::hasColumn('orders', 'user_id')) {
                $table->foreignId('user_id')->constrained()->onDelete('cascade')->first();
            }
            
            // Check if ticket_type_id exists before adding
            if (!Schema::hasColumn('orders', 'ticket_type_id')) {
                $table->foreignId('ticket_type_id')->nullable()->constrained('ticket_types')->onDelete('cascade');
            }

            // Ensure other columns exist
            if (!Schema::hasColumn('orders', 'quantity')) {
                $table->integer('quantity')->default(1);
            }
            if (!Schema::hasColumn('orders', 'total_amount')) {
                $table->decimal('total_amount', 15, 2)->default(0);
            }
            if (!Schema::hasColumn('orders', 'status')) {
                $table->string('status')->default('en attente'); // en attente, payé, annulé
            }
            if (!Schema::hasColumn('orders', 'reference')) {
                $table->string('reference')->unique()->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'ticket_type_id', 'quantity', 'total_amount', 'status', 'reference']);
        });
    }
};
