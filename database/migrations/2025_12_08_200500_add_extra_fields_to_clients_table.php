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
        Schema::table('clients', function (Blueprint $table) {
            $table->string('website')->nullable()->after('address');
            $table->string('social_media_url')->nullable()->after('website');
            $table->string('company_logo')->nullable()->after('social_media_url');
            $table->string('profile_photo')->nullable()->after('company_logo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn(['website', 'social_media_url', 'company_logo', 'profile_photo']);
        });
    }
};
