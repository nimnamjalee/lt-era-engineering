<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('career_settings', function (Blueprint $table) {
            $table->id();

            $table->unsignedInteger('team_size')->default(0);

            $table->text('team_description')->nullable();

            $table->string('heading')->default('Join Our Team');

            $table->text('introduction')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('career_settings');
    }
};