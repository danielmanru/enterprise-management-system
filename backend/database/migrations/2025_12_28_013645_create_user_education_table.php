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
        Schema::create('user_education', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users', 'id')->onDelete('cascade');
            $table->string('school');
            $table->enum('degree', [
                'senior_high_school',
                'vocational_high_school',
                'bachelor’s_degree',
                'master’s_degree',
                'doctoral_degree',
            ]);
            $table->string('field_of_study');
            $table->enum('start_month', [
                'january', 'february', 'march', 'april', 'may', 'june',
                'july', 'august', 'september', 'october', 'november', 'december',
            ]);
            $table->year('start_year');
            $table->enum('end_month', [
                'january', 'february', 'march', 'april', 'may', 'june',
                'july', 'august', 'september', 'october', 'november', 'december',
            ]);
            $table->year('end_year');
            $table->decimal('grade', 3, 2);
            $table->string('education_certificate_public_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_education', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::dropIfExists('user_education');
    }
};
