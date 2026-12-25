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
        Schema::create('contact_messages', function (Blueprint $table) {

            $table->id();

            // Visitor Details
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();

            // Message Details
            $table->string('subject');
            $table->text('message');

            // Message Status
            $table->boolean('is_read')->default(false);
            $table->boolean('is_archived')->default(false);

            // Read Date
            $table->timestamp('read_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
    }
};