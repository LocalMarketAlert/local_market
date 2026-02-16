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
        Schema::table('commodities', function (Blueprint $table) {
            // Drop foreign key if exists (assuming default naming convention)
            if (Schema::hasColumn('commodities', 'user_id')) {
                // Check if the foreign key exists by trying to drop it in a try-catch or just check indexes
                try {
                    $table->dropForeign(['user_id']);
                } catch (\Exception $e) {
                    // Ignore if not found
                }
                $table->dropColumn('user_id');
            }
            if (Schema::hasColumn('commodities', 'location')) {
                $table->dropColumn('location');
            }
            if (Schema::hasColumn('commodities', 'price_amount')) {
                $table->dropColumn('price_amount');
            }
        });

        Schema::table('prices', function (Blueprint $table) {
            if (!Schema::hasColumn('prices', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('commodity_id');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            }
        });

        Schema::table('markets', function (Blueprint $table) {
            if (!Schema::hasColumn('markets', 'location')) {
                $table->string('location')->nullable()->after('market_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('markets', function (Blueprint $table) {
            $table->dropColumn('location');
        });

        Schema::table('prices', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });

        Schema::table('commodities', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('location')->nullable();
            $table->decimal('price_amount', 10, 2)->nullable();
        });
    }
};
