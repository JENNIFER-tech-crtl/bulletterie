<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('ticket_type_id')->constrained()->onDelete('cascade');
            $table->string('reference_unique')->unique();
            $table->boolean('est_scanne')->default(false);
            $table->dateTime('date_scan')->nullable();
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 15, 2);
            $table->string('payment_method')->default('fedapay');
            $table->string('fedapay_reference')->nullable();
            $table->string('status')->default('pending');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropForeign(['order_id']);
            $table->dropForeign(['ticket_type_id']);
            $table->dropColumn(['order_id', 'ticket_type_id', 'reference_unique', 'est_scanne', 'date_scan']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['order_id']);
            $table->dropColumn(['order_id', 'amount', 'payment_method', 'fedapay_reference', 'status']);
        });
    }
};
