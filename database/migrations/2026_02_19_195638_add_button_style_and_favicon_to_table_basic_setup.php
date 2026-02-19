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
        Schema::table('table_basic_setup', function (Blueprint $table) {
           $table->string('button_style')->nullable()->after('css');
        $table->string('favicon')->nullable()->after('button_style');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('table_basic_setup', function (Blueprint $table) {
             $table->dropColumn(['button_style', 'favicon']);
        });
    }
};
