<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->enum('play_mode', ['solo', 'group', 'online'])->default('solo')->after('game_session_id');
            $table->string('partner_name')->nullable()->after('name');
        });

        Schema::table('stage_attempts', function (Blueprint $table) {
            $table->unsignedInteger('duration_seconds')->default(0)->after('stars');
        });

        Schema::create('game_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 64)->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_settings');

        Schema::table('stage_attempts', function (Blueprint $table) {
            $table->dropColumn('duration_seconds');
        });

        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['play_mode', 'partner_name']);
        });
    }
};
