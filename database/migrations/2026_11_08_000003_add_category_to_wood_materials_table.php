<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wood_materials', function (Blueprint $table) {
            $table->string('category', 50)->default('solid_wood')->after('subtitle');
        });
    }

    public function down(): void
    {
        Schema::table('wood_materials', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }
};
