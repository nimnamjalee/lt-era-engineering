
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('website_settings', function (Blueprint $table) {
            $table->string('background_color')->default('#F3F5F8');
            $table->string('header_color')->default('#07182E');
            $table->string('footer_color')->default('#07182E');
            $table->string('primary_button_color')->default('#C6A15B');
            $table->string('secondary_button_color')->default('#07182E');
            $table->string('text_color')->default('#10243C');
            $table->string('button_hover_color')->default('#D8B875');
        });
    }

    public function down(): void
    {
        Schema::table('website_settings', function (Blueprint $table) {
            $table->dropColumn([
                'background_color',
                'header_color',
                'footer_color',
                'primary_button_color',
                'secondary_button_color',
                'text_color',
                'button_hover_color',
            ]);
        });
    }
};
