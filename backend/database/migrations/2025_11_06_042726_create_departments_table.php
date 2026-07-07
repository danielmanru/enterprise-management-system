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
        Schema::create('departments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained('companies', 'id')->onDelete('cascade');
            $table->foreignUuid('branch_id')->nullable()->constrained('branches', 'id')->onDelete('cascade');
            $table->uuid('main_department_id')->nullable();
            $table->string('name');
            $table->string('code', 10);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'branch_id', 'name', 'code']);
        });

        Schema::table('departments', function (Blueprint $table) {
            $table->foreign('main_department_id')
                ->references('id')
                ->on('departments')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        Schema::table('departments', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::dropIfExists('departments');
    }
};
