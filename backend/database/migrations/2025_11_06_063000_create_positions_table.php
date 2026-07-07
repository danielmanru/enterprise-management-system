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
        Schema::create('positions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('department_id')->constrained('departments', 'id')->onDelete('cascade');
            $table->string('name');
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['department_id', 'name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        Schema::table('positions', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::dropIfExists('positions');
    }
};
