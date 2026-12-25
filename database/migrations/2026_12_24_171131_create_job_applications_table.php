<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('job_vacancy_id')
                ->constrained('job_vacancies')
                ->cascadeOnDelete();

            $table->string('applicant_name');
            $table->string('email');
            $table->string('phone');

            $table->text('cover_letter')->nullable();

            $table->string('cv_path');

            $table->string('status')->default('Pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};