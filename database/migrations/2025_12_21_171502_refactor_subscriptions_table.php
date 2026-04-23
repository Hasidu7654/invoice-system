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
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn('data');
            $table->string('invoice_number')->nullable();
            $table->string('business_name')->nullable();
            $table->string('domain_name')->nullable();
            $table->string('notification_status')->nullable();
            $table->string('subscription_status')->nullable();
            $table->date('renewal_date')->nullable();
            $table->date('payment_date')->nullable();
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->decimal('profit', 10, 2)->default(0);
            $table->string('billing_cycle')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->json('data')->nullable(); // Re-add data if rolled back
            $table->dropColumn([
                'invoice_number',
                'business_name', 
                'domain_name', 
                'notification_status', 
                'subscription_status', 
                'renewal_date', 
                'payment_date', 
                'paid_amount', 
                'profit', 
                'billing_cycle'
            ]);
        });
    }
};
