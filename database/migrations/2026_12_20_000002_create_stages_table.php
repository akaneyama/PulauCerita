<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stages', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('order_number')->default(1);
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('location_name')->default('Pos Petualangan');
            $table->string('icon_emoji', 16)->default('🏝️');
            $table->string('theme_color', 24)->default('emerald');
            $table->unsignedTinyInteger('map_x')->default(50);
            $table->unsignedTinyInteger('map_y')->default(50);
            $table->text('description')->nullable();
            $table->longText('material_content')->nullable();
            $table->enum('video_type', ['none', 'youtube', 'upload'])->default('none');
            $table->string('video_url')->nullable();
            $table->string('video_path')->nullable();
            $table->unsignedInteger('question_count')->default(5);
            $table->unsignedTinyInteger('star_1_min')->default(0);
            $table->unsignedTinyInteger('star_2_min')->default(60);
            $table->unsignedTinyInteger('star_3_min')->default(85);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stages');
    }
};
