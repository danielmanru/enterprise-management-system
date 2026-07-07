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
        Schema::create('user_personal_information', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->unique()->constrained('users', 'id')->onDelete('cascade');
            $table->date('date_of_birth');
            $table->string('id_card_number');
            $table->enum('marital_status', ['married', 'single']);
            $table->text('address');
            $table->string('phone_number', 15)->unique();
            $table->string('emergency_contact', 15)->unique();
            $table->string('profile_picture_public_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_personal_information', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
        Schema::dropIfExists('user_personal_information');
    }
};
