<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            // Basic Project Information
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category');
            $table->string('location')->nullable();

            // Project Images
            $table->string('cover_image')->nullable();

            // Rich Text Project Description
            $table->longText('description')->nullable();

            // Project Details
            $table->string('client_name')->nullable();
            $table->date('start_date')->nullable();
            $table->date('completion_date')->nullable();

            // Project Status
            $table->enum('status', ['ongoing', 'completed'])
                  ->default('ongoing');

            // Website Visibility
            $table->boolean('is_published')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
