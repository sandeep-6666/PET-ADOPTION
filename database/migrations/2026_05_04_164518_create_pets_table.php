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
        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shelter_id')->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->string('breed')->nullable();
            $table->integer('age')->nullable(); // age in months
            $table->enum('gender', ['Male', 'Female', 'Unknown'])->default('Unknown');
            $table->text('description')->nullable();
            $table->boolean('vaccination_status')->default(false);
            $table->string('image_path')->nullable();
            $table->enum('status', ['Available', 'Adopted', 'Pending'])->default('Available');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
