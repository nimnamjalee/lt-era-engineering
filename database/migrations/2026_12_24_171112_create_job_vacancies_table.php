<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_vacancies', function (Blueprint $table) {
            $table->id();

            $table->string('job_title');
            $table->string('department')->nullable();
            $table->string('location')->nullable();

            $table->string('employment_type')->nullable();

            $table->longText('description')->nullable();

            $table->longText('responsibilities')->nullable();

            $table->longText('qualifications')->nullable();

            $table->date('application_deadline');

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_vacancies');
    }
};