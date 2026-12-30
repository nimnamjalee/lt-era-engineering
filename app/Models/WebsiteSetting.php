<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
    protected $fillable = [

        // Website Branding
        'site_name',
        'tagline',
        'logo',
        'about_text',
        'email',
        'phone',
        'address',

        // About Us Details
        'about_heading',
        'company_introduction',
        'vision',
        'mission',
        'core_values',
        'about_image',

        // Website Color Settings
        'background_color',
        'header_color',
        'footer_color',
        'primary_button_color',
        'secondary_button_color',
        'text_color',
        'button_hover_color',

        // Why Choose Us Card Colors
        'why_card_background_color',
        'why_card_title_color',
        'why_card_description_color',
        'why_card_icon_color',
        'why_card_number_color',
        'why_card_border_color',
        'why_card_hover_background_color',

        // Hero Background Settings
        'hero_background_image',
        'hero_background_video',
        'hero_background_type',
        'hero_background_blur',

        // Why Choose Us Section
        'why_us_heading',
        'why_us_description',

        // Feature 01
        'feature_1_icon',
        'feature_1_title',
        'feature_1_description',

        // Feature 02
        'feature_2_icon',
        'feature_2_title',
        'feature_2_description',

        // Feature 03
        'feature_3_icon',
        'feature_3_title',
        'feature_3_description',

        // Feature 04
        'feature_4_icon',
        'feature_4_title',
        'feature_4_description',

        // Feature 05
        'feature_5_icon',
        'feature_5_title',
        'feature_5_description',
    ];
}
