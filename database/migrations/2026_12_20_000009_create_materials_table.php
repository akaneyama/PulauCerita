<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        Schema::table('stages', function (Blueprint $table) {
            $table->foreignId('material_id')->nullable()->after('id')->constrained('materials')->nullOnDelete();
        });

        Schema::table('students', function (Blueprint $table) {
            $table->foreignId('material_id')->nullable()->after('game_session_id')->constrained('materials')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropConstrainedForeignId('material_id');
        });

        Schema::table('stages', function (Blueprint $table) {
            $table->dropConstrainedForeignId('material_id');
        });

        Schema::dropIfExists('materials');
    }
};
