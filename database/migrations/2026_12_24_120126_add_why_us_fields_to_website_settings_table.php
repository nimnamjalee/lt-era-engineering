
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('website_settings', function (Blueprint $table) {

            $table->string('why_us_heading')
                ->default('Why Choose Our Engineering Group?');

            $table->text('why_us_description')->nullable();

            for ($i = 1; $i <= 5; $i++) {
                $table->string("feature_{$i}_icon")->nullable();
                $table->string("feature_{$i}_title")->nullable();
                $table->text("feature_{$i}_description")->nullable();
            }

        });
    }

    public function down(): void
    {
        Schema::table('website_settings', function (Blueprint $table) {

            $table->dropColumn([
                'why_us_heading',
                'why_us_description',

                'feature_1_icon',
                'feature_1_title',
                'feature_1_description',

                'feature_2_icon',
                'feature_2_title',
                'feature_2_description',

                'feature_3_icon',
                'feature_3_title',
                'feature_3_description',

                'feature_4_icon',
                'feature_4_title',
                'feature_4_description',

                'feature_5_icon',
                'feature_5_title',
                'feature_5_description',
            ]);

        });
    }
};
