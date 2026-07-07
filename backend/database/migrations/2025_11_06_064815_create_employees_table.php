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
        Schema::create('employees', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignUuid('user_id')->unique()->constrained('users', 'id')->onDelete('cascade');
            $table->foreignUuid('company_id')->constrained('companies', 'id')->onDelete('cascade');
            $table->foreignUuid('branch_id')->nullable()->constrained('branches', 'id')->onDelete('cascade');
            $table->foreignUuid('department_id')->constrained('departments', 'id')->onDelete('cascade');
            $table->foreignUuid('position_id')->constrained('positions', 'id')->onDelete('cascade');
            $table->enum('employee_status', [
                'permanent',
                'contract',
                'intern',

            ]);
            $table->date('start_date');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        Schema::table('employees', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::dropIfExists('employees');
    }
};
