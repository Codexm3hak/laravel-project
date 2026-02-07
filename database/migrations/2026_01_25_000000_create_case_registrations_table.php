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
        Schema::create('case_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // The client
            $table->string('full_name');
            $table->string('phone');
            $table->string('case_type');
            $table->text('case_details');
            $table->foreignId('lawyer_id')->constrained('users')->onDelete('cascade'); // Selected lawyer
            $table->string('document_path')->nullable();
            $table->enum('status', ['pending', 'reviewed', 'active', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('case_registrations');
    }
};
