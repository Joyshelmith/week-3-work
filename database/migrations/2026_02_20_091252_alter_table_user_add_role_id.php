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
        Schema::table('user', function (Blueprint $table) {
            $table->foreign('role_id')->references('id')->on('roles');
            $table->dropColumn('is_active');
            $table->string('user_image')->nullable();
            $table->unsignedBigInteger('role_id');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user', function (Blueprint $table) {
            $table->dropColumn('is_active');
            $table->dropColumn('user_image');
            $table->dropColumn('role_id');

            $table->dropForeign(['role_id']);
        });
    }
};
