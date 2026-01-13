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
        Schema::create('c_m_s', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->text('subtitle')->nullable();
            $table->text('description')->nullable();
            $table->text('feture_one')->nullable();
            $table->text('feture_two')->nullable();
            $table->text('feture_three')->nullable();
            $table->text('feture_four')->nullable();
            $table->text('feture_five')->nullable();
            $table->text('feture_six')->nullable();
            $table->text('feture_seven')->nullable();
            $table->text('feture_eight')->nullable();
            $table->text('feture_nine')->nullable();
            $table->text('feture_ten')->nullable();
            $table->string('image_one')->nullable();
            $table->string('image_two')->nullable();
            $table->string('image_three')->nullable();
            $table->string('image_four')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('c_m_s');
    }
};
