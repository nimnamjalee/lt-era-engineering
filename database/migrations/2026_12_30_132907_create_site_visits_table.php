
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_visits', function (Blueprint $table) {
            $table->id();

            // Unique visitor identification
            $table->string('visitor_id', 64)->index();

            // Visited website page
            $table->string('page', 500)->nullable();

            // Visitor information
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->text('referer')->nullable();

            $table->timestamps();

            // Analytics query indexes
            $table->index('created_at');
            $table->index(['page', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_visits');
    }
};
