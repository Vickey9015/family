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
        Schema::create('families', function (Blueprint $table) {
            $table->id();
            // Head of Family Details
            $table->string('head_name');
            $table->string('head_surname');
            $table->date('head_birthdate');
            $table->string('head_mobile');
            $table->text('head_address');
            $table->string('head_state')->nullable();
            $table->string('head_city')->nullable();
            $table->string('head_pincode')->nullable();
            $table->boolean('head_is_married')->default(false);
            $table->date('head_wedding_date')->nullable();
            $table->json('head_hobbies')->nullable(); // Store hobbies as JSON
            $table->string('head_photo_path')->nullable(); // Store photo path

            // For family members, you'd typically use a separate table and a hasMany relationship.
            // For a simpler start, you could store them as JSON here, but it's less ideal for querying.
            // Let's assume a separate table is the better approach for full detail.
            // For now, we'll keep it simple for the form data without separate members yet in DB.

            $table->timestamps();
        });

        // Optional: If you want to store family members in a separate table (recommended for scalability)
        Schema::create('family_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('family_id')->constrained()->onDelete('cascade'); // Links to the families table
            $table->string('name');
            $table->date('birthdate');
            $table->boolean('is_married')->default(false);
            $table->date('wedding_date')->nullable();
            $table->string('education')->nullable();
            $table->string('photo_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('family_members'); // Drop child table first
        Schema::dropIfExists('families');
    }
};