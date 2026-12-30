
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\WebsiteSettingController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\DivisionController;
use App\Http\Controllers\Admin\WhyChooseUsFeatureController;
use App\Http\Controllers\Admin\CareerController;
use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\MediaLibraryController;

use App\Http\Controllers\CareerApplicationController;

use App\Http\Controllers\DivisionController as PublicDivisionController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ContactMessageController;

use App\Models\WebsiteSetting;
use App\Models\Project;
use App\Models\Blog;
use App\Models\Division;
use App\Models\WhyChooseUsFeature;
use App\Models\CareerSetting;
use App\Models\JobVacancy;


// ==========================================
// DEFAULT LOGIN REDIRECT
// ==========================================

Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');


// ==========================================
// MAIN WEBSITE - HOME PAGE
// ==========================================

Route::get('/', function () {

    $settings = WebsiteSetting::first();

    $projects = Project::where('is_published', true)
        ->latest()
        ->get();

    $blogs = Blog::where('is_published', true)
        ->whereNotNull('published_at')
        ->latest('published_at')
        ->take(3)
        ->get();

    $divisions = Division::where('is_active', true)
        ->orderBy('sort_order')
        ->get();

    $features = WhyChooseUsFeature::where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();

    return view('home', compact(
        'settings',
        'projects',
        'blogs',
        'divisions',
        'features'
    ));

})->name('home');


// ==========================================
// PUBLIC WEBSITE ROUTES
// ==========================================


// ABOUT US PAGE

Route::get('/about', function () {

    $settings = WebsiteSetting::first();

    return view('about', compact('settings'));

})->name('about');


// PROJECT DETAILS

Route::get('/projects/{project:slug}', [ProjectController::class, 'show'])
    ->name('projects.show');


// ENGINEERING DIVISION DETAILS

Route::get('/divisions/{division:slug}', [PublicDivisionController::class, 'show'])
    ->name('divisions.show');


// VIDEOS

Route::get('/videos', [VideoController::class, 'publicIndex'])
    ->name('videos.index');


// BLOGS

Route::get('/blogs', [BlogController::class, 'publicIndex'])
    ->name('blogs.index');


// BLOG DETAILS

Route::get('/blogs/{blog:slug}', [BlogController::class, 'show'])
    ->name('blogs.show');


// ==========================================
// JOIN OUR TEAM - PUBLIC CAREERS PAGE
// ==========================================

Route::get('/careers', function () {

    $settings = WebsiteSetting::first();

    $careerSettings = CareerSetting::first();

    $vacancies = JobVacancy::where('is_active', true)
        ->latest()
        ->get();

    return view('careers', compact(
        'settings',
        'careerSettings',
        'vacancies'
    ));

})->name('careers');


// ==========================================
// PUBLIC JOB APPLICATION SUBMISSION
// ==========================================

Route::post('/careers/apply', [CareerApplicationController::class, 'store'])
    ->name('careers.apply');


// ==========================================
// CONTACT US - PUBLIC FORM
// ==========================================

Route::post('/contact', [ContactMessageController::class, 'store'])
    ->name('contact.store');


// ==========================================
// ADMIN PANEL
// ==========================================

Route::prefix('admin')->name('admin.')->group(function () {

    // ======================================
    // ADMIN LOGIN
    // ======================================

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');


    // ======================================
    // PROTECTED ADMIN ROUTES
    // ======================================

    Route::middleware(['auth', 'admin'])->group(function () {

        // ==================================
        // DASHBOARD
        // ==================================

        Route::get('/dashboard', [AuthController::class, 'dashboard'])
            ->name('dashboard');


        // ==================================
        // ADMIN ACCOUNT SETTINGS
        // ==================================

        Route::get('/account', [AccountController::class, 'edit'])
            ->name('account.edit');

        Route::put('/account', [AccountController::class, 'update'])
            ->name('account.update');


        // ==================================
        // MEDIA LIBRARY
        // ==================================

        Route::get('/media-library', [MediaLibraryController::class, 'index'])
            ->name('media-library');

        Route::delete('/media-library/{media}', [MediaLibraryController::class, 'destroy'])
            ->name('media-library.destroy');


        // ==================================
        // CONTACT MESSAGE MANAGEMENT
        // ==================================

        Route::get('/contact-messages', [ContactMessageController::class, 'index'])
            ->name('contact-messages.index');

        Route::get('/contact-messages/archived', [ContactMessageController::class, 'archived'])
            ->name('contact-messages.archived');

        Route::get('/contact-messages/{contactMessage}', [ContactMessageController::class, 'show'])
            ->name('contact-messages.show');

        Route::patch('/contact-messages/{contactMessage}/read', [ContactMessageController::class, 'markRead'])
            ->name('contact-messages.read');

        Route::patch('/contact-messages/{contactMessage}/unread', [ContactMessageController::class, 'markUnread'])
            ->name('contact-messages.unread');

        Route::patch('/contact-messages/{contactMessage}/archive', [ContactMessageController::class, 'archive'])
            ->name('contact-messages.archive');

        Route::patch('/contact-messages/{contactMessage}/restore', [ContactMessageController::class, 'restore'])
            ->name('contact-messages.restore');

        Route::delete('/contact-messages/{contactMessage}', [ContactMessageController::class, 'destroy'])
            ->name('contact-messages.destroy');


        // ==================================
        // WEBSITE BRANDING
        // ==================================

        Route::get('/branding', [WebsiteSettingController::class, 'branding'])
            ->name('branding');

        Route::post('/branding', [WebsiteSettingController::class, 'updateBranding'])
            ->name('branding.update');


        // ==================================
        // ABOUT US MANAGEMENT
        // ==================================

        Route::get('/about-settings', [WebsiteSettingController::class, 'about'])
            ->name('about');

        Route::post('/about-settings', [WebsiteSettingController::class, 'updateAbout'])
            ->name('about.update');


        // ==================================
        // WHY CHOOSE US MANAGEMENT
        // ==================================

        Route::get('/services', [WhyChooseUsFeatureController::class, 'index'])
            ->name('services');

        Route::post('/services/heading', [WebsiteSettingController::class, 'updateServices'])
            ->name('services.heading.update');

        Route::resource('/services/features', WhyChooseUsFeatureController::class)
            ->names('services.features')
            ->except(['show']);


        // ==================================
        // WEBSITE COLOR SETTINGS
        // ==================================

        Route::get('/settings', [WebsiteSettingController::class, 'edit'])
            ->name('settings');

        Route::post('/settings', [WebsiteSettingController::class, 'update'])
            ->name('settings.update');


        // ==================================
        // PROJECT MANAGEMENT
        // ==================================

        Route::post('/projects/upload-editor-image', [ProjectController::class, 'uploadEditorImage'])
            ->name('projects.upload-editor-image');

        Route::resource('/projects', ProjectController::class)
            ->except(['show']);


        // ==================================
        // ENGINEERING DIVISIONS
        // ==================================

        Route::resource('/divisions', DivisionController::class)
            ->except(['show']);


        // ==================================
        // CAREERS & EMPLOYEE MANAGEMENT
        // ==================================

        Route::get('/careers', [CareerController::class, 'index'])
            ->name('careers.index');

        Route::post('/careers/team', [CareerController::class, 'updateTeam'])
            ->name('careers.team.update');


        // ==================================
        // JOB VACANCY MANAGEMENT
        // ==================================

        Route::resource('/careers/vacancies', CareerController::class)
            ->names('careers.vacancies')
            ->parameters(['vacancies' => 'career'])
            ->except(['show']);


        // ==================================
        // JOB APPLICATION MANAGEMENT
        // ==================================

        Route::get('/careers/applications', [CareerController::class, 'applications'])
            ->name('careers.applications');

        Route::get('/careers/applications/{application}/cv', [CareerController::class, 'downloadCv'])
            ->name('careers.applications.cv');

        Route::patch('/careers/applications/{application}/status', [CareerController::class, 'updateApplicationStatus'])
            ->name('careers.applications.status');

        Route::delete('/careers/applications/{application}', [CareerController::class, 'destroyApplication'])
            ->name('careers.applications.destroy');


        // ==================================
        // VIDEO MANAGEMENT
        // ==================================

        Route::resource('/videos', VideoController::class)
            ->only(['index', 'create', 'store', 'destroy']);


        // ==================================
        // BLOG MANAGEMENT
        // ==================================

        Route::resource('/blogs', BlogController::class)
            ->except(['show']);


        // ==================================
        // ADMIN LOGOUT
        // ==================================

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

    });

});
