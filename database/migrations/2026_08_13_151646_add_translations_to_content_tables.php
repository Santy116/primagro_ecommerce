<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('company_profiles', function (Blueprint $table) {
            $table->json('translations')->nullable()->after('logo');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->json('translations')->nullable()->after('status');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->json('translations')->nullable()->after('status');
        });

        Schema::table('galleries', function (Blueprint $table) {
            $table->json('translations')->nullable()->after('status');
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->json('translations')->nullable()->after('published_at');
        });
    }

    public function down(): void
    {
        Schema::table('company_profiles', function (Blueprint $table) {
            $table->dropColumn('translations');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('translations');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('translations');
        });

        Schema::table('galleries', function (Blueprint $table) {
            $table->dropColumn('translations');
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('translations');
        });
    }
};