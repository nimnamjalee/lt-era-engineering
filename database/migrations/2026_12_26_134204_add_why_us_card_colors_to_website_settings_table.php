
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('website_settings', function (Blueprint $table) {
            $table->string('why_card_background_color')->default('#182B46');
            $table->string('why_card_title_color')->default('#FFFFFF');
            $table->string('why_card_description_color')->default('#C5CCD6');
            $table->string('why_card_icon_color')->default('#D6B66A');
            $table->string('why_card_number_color')->default('#C6A15B');
            $table->string('why_card_border_color')->default('#C6A15B');
            $table->string('why_card_hover_background_color')->default('#203653');
        });
    }

    public function down(): void
    {
        Schema::table('website_settings', function (Blueprint $table) {
            $table->dropColumn([
                'why_card_background_color',
                'why_card_title_color',
                'why_card_description_color',
                'why_card_icon_color',
                'why_card_number_color',
                'why_card_border_color',
                'why_card_hover_background_color',
            ]);
        });
    }
};
