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
        Schema::table('companies', function (Blueprint $table) {
            $table->text('default_notes')->nullable()->after('address');
            $table->text('default_terms')->nullable()->after('default_notes');
            $table->text('default_payment_details')->nullable()->after('default_terms');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['default_notes', 'default_terms', 'default_payment_details']);
        });
    }
};
