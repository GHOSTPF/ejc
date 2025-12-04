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
        Schema::table('lanchinhos', function (Blueprint $table) {
            $table->enum('tipo', ['entrada', 'saida'])->default('entrada')->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lanchinhos', function (Blueprint $table) {
            //
        });
    }
};
