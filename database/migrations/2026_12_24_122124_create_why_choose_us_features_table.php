
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('why_choose_us_features', function (Blueprint $table) {
            $table->id();
            $table->string('icon')->nullable();
            $table->string('title');
            $table->text('description');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Copy the existing five features from website_settings.
        $settings = DB::table('website_settings')->first();

        $defaults = [
            1 => [
                'icon' => '✦',
                'title' => 'Quality-Focused Solutions',
                'description' => 'We maintain high standards of quality and attention to detail in every engineering project.',
            ],
            2 => [
                'icon' => '♙',
                'title' => 'Skilled & Dedicated Team',
                'description' => 'Our dedicated team works together to provide effective solutions across different engineering fields.',
            ],
            3 => [
                'icon' => '♧',
                'title' => 'Client-Focused Approach',
                'description' => 'We understand our clients’ requirements and work towards solutions that match their expectations.',
            ],
            4 => [
                'icon' => '◷',
                'title' => 'Reliable Project Delivery',
                'description' => 'We value proper planning, coordination and timely progress throughout every project.',
            ],
            5 => [
                'icon' => '⌘',
                'title' => 'Multi-Disciplinary Expertise',
                'description' => 'We bring Civil, Mechanical, Electrical and Technology engineering services together.',
            ],
        ];

        foreach ($defaults as $number => $default) {
            $iconField = "feature_{$number}_icon";
            $titleField = "feature_{$number}_title";
            $descriptionField = "feature_{$number}_description";

            DB::table('why_choose_us_features')->insert([
                'icon' => $settings && !empty($settings->$iconField)
                    ? $settings->$iconField : $default['icon'],

                'title' => $settings && !empty($settings->$titleField)
                    ? $settings->$titleField : $default['title'],

                'description' => $settings && !empty($settings->$descriptionField)
                    ? $settings->$descriptionField : $default['description'],

                'sort_order' => $number,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('why_choose_us_features');
    }
};
