<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {

            $table->longText('objectives')->nullable();
            $table->longText('scope_of_work')->nullable();
            $table->longText('engineering_solutions')->nullable();
            $table->longText('challenges')->nullable();
            $table->longText('outcomes')->nullable();
            $table->longText('technologies')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {

            $table->dropColumn([
                'objectives',
                'scope_of_work',
                'engineering_solutions',
                'challenges',
                'outcomes',
                'technologies',
            ]);

        });
    }
};
