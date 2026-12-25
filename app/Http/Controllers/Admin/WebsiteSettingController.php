<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WebsiteSettingController extends Controller
{
    // Get or create website settings
    private function getSettings()
    {
        return WebsiteSetting::firstOrCreate(
            [],
            [
                'site_name' => 'LT ERA ENGINEERING GROUP',
                'tagline' => 'BUILDING THE FUTURE',

                // Default About Us Details
                'about_heading' => 'Engineering a Better Tomorrow',

                // Default Website Colors
                'background_color' => '#F3F5F8',
                'header_color' => '#07182E',
                'footer_color' => '#07182E',
                'primary_button_color' => '#C6A15B',
                'secondary_button_color' => '#07182E',
                'text_color' => '#10243C',
                'button_hover_color' => '#D8B875',

                // Why Choose Us Defaults
                'why_us_heading' => 'Why Choose Our Engineering Group?',
                'why_us_description' => "We are committed to delivering reliable, practical and quality engineering solutions that meet our clients' needs.",

                'feature_1_icon' => '⭐',
                'feature_1_title' => 'Quality-Focused Solutions',
                'feature_1_description' => 'We maintain high standards of quality and attention to detail in every engineering project.',

                'feature_2_icon' => '👥',
                'feature_2_title' => 'Skilled & Dedicated Team',
                'feature_2_description' => 'Our dedicated team works together to provide effective solutions across different engineering fields.',

                'feature_3_icon' => '🤝',
                'feature_3_title' => 'Client-Focused Approach',
                'feature_3_description' => "We understand our clients' requirements and work towards solutions that match their expectations.",

                'feature_4_icon' => '📋',
                'feature_4_title' => 'Reliable Project Delivery',
                'feature_4_description' => 'We value proper planning, coordination and timely progress throughout every project.',

                'feature_5_icon' => '⚙️',
                'feature_5_title' => 'Multi-Disciplinary Expertise',
                'feature_5_description' => 'We bring Civil, Mechanical, Electrical and Technology engineering services together.',
            ]
        );
    }

    // ==========================================
    // WEBSITE BRANDING
    // ==========================================

    public function branding()
    {
        $settings = $this->getSettings();

        return view('admin.branding', compact('settings'));
    }

    public function updateBranding(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'about_text' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
        ]);

        $settings = $this->getSettings();

        $data = $request->only([
            'site_name',
            'tagline',
            'about_text',
            'email',
            'phone',
            'address',
        ]);

        if ($request->hasFile('logo')) {

            if ($settings->logo) {
                Storage::disk('public')->delete($settings->logo);
            }

            $data['logo'] = $request->file('logo')
                ->store('website-logos', 'public');
        }

        $settings->update($data);

        return back()->with(
            'success',
            'Website branding updated successfully!'
        );
    }

    // ==========================================
    // ABOUT US MANAGEMENT
    // ==========================================

    public function about()
    {
        $settings = $this->getSettings();

        return view('admin.about-settings', compact('settings'));
    }

    public function updateAbout(Request $request)
    {
        $request->validate([
            'about_heading' => 'required|string|max:255',
            'company_introduction' => 'nullable|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'core_values' => 'nullable|string',
            'about_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $settings = $this->getSettings();

        $data = $request->only([
            'about_heading',
            'company_introduction',
            'vision',
            'mission',
            'core_values',
        ]);

        if ($request->hasFile('about_image')) {

            if ($settings->about_image) {
                Storage::disk('public')->delete($settings->about_image);
            }

            $data['about_image'] = $request->file('about_image')
                ->store('about-images', 'public');
        }

        $settings->update($data);

        return back()->with(
            'success',
            'About Us details updated successfully!'
        );
    }

    // ==========================================
    // WHY CHOOSE US / SERVICES MANAGEMENT
    // ==========================================

    // Display Services Management Page
    public function services()
    {
        $settings = $this->getSettings();

        return view('admin.services', compact('settings'));
    }

    // Update Why Choose Us Section
    public function updateServices(Request $request)
    {
        $rules = [
            'why_us_heading' => 'required|string|max:255',
            'why_us_description' => 'required|string',
        ];

        for ($i = 1; $i <= 5; $i++) {
            $rules["feature_{$i}_icon"] = 'nullable|string|max:100';
            $rules["feature_{$i}_title"] = 'required|string|max:255';
            $rules["feature_{$i}_description"] = 'required|string';
        }

        $request->validate($rules);

        $settings = $this->getSettings();

        $data = $request->only([
            'why_us_heading',
            'why_us_description',
        ]);

        for ($i = 1; $i <= 5; $i++) {
            $data["feature_{$i}_icon"] = $request->input("feature_{$i}_icon");
            $data["feature_{$i}_title"] = $request->input("feature_{$i}_title");
            $data["feature_{$i}_description"] = $request->input("feature_{$i}_description");
        }

        $settings->update($data);

        return back()->with(
            'success',
            'Why Choose Us section updated successfully!'
        );
    }

    // ==========================================
    // WEBSITE COLOR SETTINGS
    // ==========================================

    public function edit()
    {
        $settings = $this->getSettings();

        return view('admin.color-settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'background_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'header_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'footer_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'primary_button_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'secondary_button_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'text_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'button_hover_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $settings = $this->getSettings();

        $settings->update($request->only([
            'background_color',
            'header_color',
            'footer_color',
            'primary_button_color',
            'secondary_button_color',
            'text_color',
            'button_hover_color',
        ]));

        return back()->with(
            'success',
            'Website colors updated successfully!'
        );
    }
}
