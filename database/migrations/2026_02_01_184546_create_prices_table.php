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
        Schema::create('prices', function (Blueprint $table) {
            $table->id('price_id');
            $table->date('date');
            $table->unsignedBigInteger('market_id');
            $table->unsignedBigInteger('commodity_id');
            $table->string('price_type');
            $table->string('currency');
            $table->decimal('price', 10, 2);
            $table->decimal('usd_price', 10, 2);
            $table->timestamps();

            $table->foreign('market_id')
                  ->references('market_id')
                  ->on('markets')
                  ->onDelete('cascade');

            $table->foreign('commodity_id')
                  ->references('commodity_id')
                  ->on('commodities')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prices');
    }
};
