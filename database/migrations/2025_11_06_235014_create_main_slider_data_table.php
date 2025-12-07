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
        Schema::create('main_slider_data', function (Blueprint $table) {
            $table->id();
            $table->string('first_quote')->nullable();
            $table->string('second_quote')->nullable();
            $table->string('media_file')->nullable();
            $table->string('yellow_quote')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('main_slider_data');
    }
};
