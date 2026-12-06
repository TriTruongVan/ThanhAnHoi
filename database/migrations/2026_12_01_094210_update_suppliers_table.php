<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            $table->string('street')->nullable();
            $table->unsignedInteger('ward')->nullable();
            $table->unsignedInteger('city')->nullable();

            $table->dropColumn('address');
        });
    }

    public function down(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            $table->string('address')->nullable();

            $table->dropColumn([
                'street',
                'ward',
                'city',
            ]);
        });
    }
};