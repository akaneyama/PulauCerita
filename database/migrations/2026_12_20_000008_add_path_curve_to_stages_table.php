<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stages', function (Blueprint $table) {
            $table->string('path_curve', 16)->default('auto')->after('map_y');
            $table->unsignedTinyInteger('curve_intensity')->default(60)->after('path_curve');
        });
    }

    public function down(): void
    {
        Schema::table('stages', function (Blueprint $table) {
            $table->dropColumn(['path_curve', 'curve_intensity']);
        });
    }
};
