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
        Schema::create('user_company_roles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_company_access_id')->constrained('user_company_accesses', 'id')->onDelete('cascade');
            $table->foreignUuid('role_id')->constrained('roles', 'id')->onDelete('cascade');
            $table->timestamps();
            // $table->softDeletes();

            $table->unique(['user_company_access_id', 'role_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        // Schema::table('user_company_roles', function (Blueprint $table) {
        //     $table->dropSoftDeletes();
        // });
        Schema::dropIfExists('user_company_roles');
    }
};
