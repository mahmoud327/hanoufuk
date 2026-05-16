<?php

use App\Http\Controllers\Admin\AboutUsController as AdminAboutUsController;
use App\Http\Controllers\Admin\AccreditationsController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AreaController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\BookingRealEstateController;
use App\Http\Controllers\Admin\CalendarController;
use App\Http\Controllers\Admin\InstituteController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\Admin\ChartsController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\ContactUsController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DegreeStudyController;
use App\Http\Controllers\Admin\EmailController;
use App\Http\Controllers\Admin\FeatureController;
use App\Http\Controllers\Admin\FormController;
use App\Http\Controllers\Admin\HousingsController;
use App\Http\Controllers\Admin\IconsController;
use App\Http\Controllers\Admin\InsurancesController;
use App\Http\Controllers\Admin\LayoutsController;
use App\Http\Controllers\Admin\MapsController;
use App\Http\Controllers\Admin\NotificationRealEstateController;
use App\Http\Controllers\Admin\PagesController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\PickupsController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\RealEstateController;
use App\Http\Controllers\Admin\RequestRealEstateController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ShortCourseController;
use App\Http\Controllers\Admin\StateController;
use App\Http\Controllers\Admin\TablesController;
use App\Http\Controllers\Admin\TermController;
use App\Http\Controllers\Admin\TermsController;
use App\Http\Controllers\Admin\UiElementsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\EnglishCountrysideController;
use App\Http\Controllers\Admin\TripCategoryController;
use App\Http\Controllers\Admin\TripController;
use App\Http\Controllers\Admin\TripItemController;
use App\Models\Trip;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
 */

Route::get('/upload-translations', [App\Http\Controllers\TranslationController::class, 'showForm']);
Route::post('/upload-translations', [App\Http\Controllers\TranslationController::class, 'importExcel']);

Route::post('/trip/create', function (Request $request) {

    // 1️⃣ إنشاء الرحلة أولاً
    $trip = Trip::create([
        'name'        => ['ar' => $request->name_ar, 'en' => $request->name_en],
        'description' => ['ar' => $request->description_ar, 'en' => $request->description_en],
        'country_id'  => $request->country,
    ]);

    // 2️⃣ لو في صورة، نرفعها على الرحلة الجديدة
    if ($request->hasFile('image')) {
        $media = $trip
            ->addMedia($request->file('image'))
            ->withCustomProperties([
                'title' => [
                    'ar' => $request->title_ar,
                    'en' => $request->title_en,
                ],
            ])
            ->toMediaCollection('trip');
    }
    refreshPublicStorage();

    return response()->json([
        'message' => 'Trip created successfully!',
        'trip'    => $trip,
        'image'   => $trip->image ?? null,
        'title'   => $trip->image_title ?? null,
    ]);
});

Route::get('/test', function () {
    User::create([
        'email'    => 'admin@gmail.com',
        'fullname' => 'admin',
        "phone"    => "011",
        'password' => bcrypt('admin'),
    ]);
    return view('welcome');
});
Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.check');
Route::group(
    ['prefix' => LaravelLocalization::setLocale(), 'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']],
    function () {
        Route::middleware(['auth'])->group(function () {
            Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
            Route::resource('categories', CategoryController::class);
            Route::resource('bookings', BookingController::class);
            Route::resource('courses', CourseController::class);
                          Route::resource('trips', TripController::class);
                Route::resource('trip_categories', TripCategoryController::class);
                Route::resource('trip_items', TripItemController::class);
Route::resource('countrysides', EnglishCountrysideController::class);

            Route::resource(
                'short-courses',
                ShortCourseController::class
            )->except(['show']);
            Route::resource('degree-studies', DegreeStudyController::class);
            Route::resource('payment-methods', PaymentMethodController::class);

            Route::put('bookings/{booking}/change-status',
                [BookingController::class, 'changeStatus']
            )->name('bookings.change-status');

            Route::resource('institutes', InstituteController::class);
            Route::resource('features', FeatureController::class);
            Route::resource('pickups', PickupsController::class);
            Route::resource('insurances', InsurancesController::class);
            Route::resource('housings', HousingsController::class);
            Route::resource('accreditations', AccreditationsController::class);
            Route::post('institutes/gallery/upload', [InstituteController::class, 'uploadGallery'])
                ->name('institutes.gallery.upload');
                
                      Route::post('/institutes/gallery', [InstituteController::class, 'deleteGallery'])
            ->name("institutes.gallery.delete");
            

            Route::resource('banners', BannerController::class);
            Route::resource('blogs', BlogController::class);
            Route::resource('projects', ProjectController::class);
            Route::post('/projects/upload-images', [ProjectController::class, 'uploadImages'])
                ->name('projects.uploadImages');

            Route::resource('about-us', AdminAboutUsController::class);
            Route::resource('partners', PartnerController::class);
            Route::resource('certificates', CertificateController::class);
            Route::resource('admins', AdminController::class);
            Route::resource('roles', RoleController::class);
            Route::resource('cities', CityController::class);
            Route::resource('areas', AreaController::class);
            Route::resource('users', UserController::class);
            Route::resource('booking-real-estates', BookingRealEstateController::class);
            Route::resource('requests-real-estates', RequestRealEstateController::class);
            Route::resource('notification-real-estates', NotificationRealEstateController::class);
            Route::resource('real-estates', RealEstateController::class);
            Route::post('/realestates/upload-images', [AuctRealEstateControllerionController::class, 'uploadImages'])
                ->name('realestates.uploadImages');
            // routes/web.p
            Route::post('/real-estate/{id}/toggle-status', [RealEstateController::class, 'toggleStatus'])->name('real-estates.toggleStatus');
            Route::resource('contact-us', ContactUsController::class);
            Route::patch('/real-estate/{id}/toggle-distinguished', [RealEstateController::class, 'toggleDistinguished'])
                ->name('real-estate.toggle-distinguished');

            Route::get('terms', [TermController::class, 'edit'])->name('term.edit');
            Route::put('terms', [TermController::class, 'update'])->name('terms.update');
            Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
            Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

// Calendar Route
            Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');
            Route::resource('states', StateController::class);
            Route::resource('cities', CityController::class);
            Route::resource('countries', CountryController::class);
// Email Routes
            Route::get('/email/inbox', [EmailController::class, 'inbox'])->name('email.inbox');
            Route::get('/email/read', [EmailController::class, 'read'])->name('email.read');
            Route::get('/email/compose', [EmailController::class, 'compose'])->name('email.compose');

// Layouts Routes
            Route::get('/layouts/light-sidebar', [LayoutsController::class, 'lightSidebar'])->name('layouts.light-sidebar');
            Route::get('/layouts/compact-sidebar', [LayoutsController::class, 'compactSidebar'])->name('layouts.compact-sidebar');
            Route::get('/layouts/icon-sidebar', [LayoutsController::class, 'iconSidebar'])->name('layouts.icon-sidebar');
            Route::get('/layouts/boxed', [LayoutsController::class, 'boxed'])->name('layouts.boxed');

// Horizontal Layouts Routes
            Route::get('/layouts/horizontal', [LayoutsController::class, 'horizontal'])->name('layouts.horizontal');
            Route::get('/layouts/hori-topbar-dark', [LayoutsController::class, 'horiTopbarDark'])->name('layouts.hori-topbar-dark');
            Route::get('/layouts/hori-boxed-width', [LayoutsController::class, 'horiBoxedWidth'])->name('layouts.hori-boxed-width');

// Authentication Routes
            Route::get('/auth/login', [AuthController::class, 'login'])->name('auth.login');
            Route::get('/auth/register', [AuthController::class, 'register'])->name('auth.register');
            Route::get('/auth/recoverpw', [AuthController::class, 'recoverPassword'])->name('auth.recoverpw');
            Route::get('/auth/lock-screen', [AuthController::class, 'lockScreen'])->name('auth.lock-screen');

// Utility Pages Routes
            Route::get('/pages/starter', [PagesController::class, 'starter'])->name('pages.starter');
            Route::get('/pages/maintenance', [PagesController::class, 'maintenance'])->name('pages.maintenance');
            Route::get('/pages/comingsoon', [PagesController::class, 'comingSoon'])->name('pages.comingsoon');
            Route::get('/pages/timeline', [PagesController::class, 'timeline'])->name('pages.timeline');
            Route::get('/pages/faqs', [PagesController::class, 'faqs'])->name('pages.faqs');
            Route::get('/pages/pricing', [PagesController::class, 'pricing'])->name('pages.pricing');
            Route::get('/pages/404', [PagesController::class, 'error404'])->name('pages.404');
            Route::get('/pages/500', [PagesController::class, 'error500'])->name('pages.500');

// UI Elements Routes
            Route::get('/ui/alerts', [UiElementsController::class, 'alerts'])->name('ui.alerts');
            Route::get('/ui/badge', [UiElementsController::class, 'badge'])->name('ui.badge');
            Route::get('/ui/breadcrumb', [UiElementsController::class, 'breadcrumb'])->name('ui.breadcrumb');
            Route::get('/ui/buttons', [UiElementsController::class, 'buttons'])->name('ui.buttons');
            Route::get('/ui/cards', [UiElementsController::class, 'cards'])->name('ui.cards');
            Route::get('/ui/carousel', [UiElementsController::class, 'carousel'])->name('ui.carousel');
            Route::get('/ui/dropdowns', [UiElementsController::class, 'dropdowns'])->name('ui.dropdowns');
            Route::get('/ui/grid', [UiElementsController::class, 'grid'])->name('ui.grid');
            Route::get('/ui/images', [UiElementsController::class, 'images'])->name('ui.images');
            Route::get('/ui/lightbox', [UiElementsController::class, 'lightbox'])->name('ui.lightbox');
            Route::get('/ui/modals', [UiElementsController::class, 'modals'])->name('ui.modals');
            Route::get('/ui/offcanvas', [UiElementsController::class, 'offcanvas'])->name('ui.offcanvas');
            Route::get('/ui/rangeslider', [UiElementsController::class, 'rangeslider'])->name('ui.rangeslider');
            Route::get('/ui/session-timeout', [UiElementsController::class, 'sessionTimeout'])->name('ui.session-timeout');
            Route::get('/ui/pagination', [UiElementsController::class, 'pagination'])->name('ui.pagination');
            Route::get('/ui/progressbars', [UiElementsController::class, 'progressbars'])->name('ui.progressbars');
            Route::get('/ui/placeholders', [UiElementsController::class, 'placeholders'])->name('ui.placeholders');
            Route::get('/ui/sweet-alert', [UiElementsController::class, 'sweetAlert'])->name('ui.sweet-alert');
            Route::get('/ui/tabs-accordions', [UiElementsController::class, 'tabsAccordions'])->name('ui.tabs-accordions');
            Route::get('/ui/typography', [UiElementsController::class, 'typography'])->name('ui.typography');
            Route::get('/ui/toasts', [UiElementsController::class, 'toasts'])->name('ui.toasts');
            Route::get('/ui/video', [UiElementsController::class, 'video'])->name('ui.video');
            Route::get('/ui/popover-tooltips', [UiElementsController::class, 'popoverTooltips'])->name('ui.popover-tooltips');
            Route::get('/ui/rating', [UiElementsController::class, 'rating'])->name('ui.rating');

// Forms Routes
            Route::get('/form/elements', [FormController::class, 'elements'])->name('form.elements');
            Route::get('/form/validation', [FormController::class, 'validation'])->name('form.validation');
            Route::get('/form/advanced', [FormController::class, 'advanced'])->name('form.advanced');
            Route::get('/form/editors', [FormController::class, 'editors'])->name('form.editors');
            Route::get('/form/uploads', [FormController::class, 'uploads'])->name('form.uploads');
            Route::get('/form/xeditable', [FormController::class, 'xeditable'])->name('form.xeditable');
            Route::get('/form/wizard', [FormController::class, 'wizard'])->name('form.wizard');
            Route::get('/form/mask', [FormController::class, 'mask'])->name('form.mask');

// Tables Routes
            Route::get('/tables/basic', [TablesController::class, 'basic'])->name('tables.basic');
            Route::get('/tables/datatable', [TablesController::class, 'datatable'])->name('tables.datatable');
            Route::get('/tables/responsive', [TablesController::class, 'responsive'])->name('tables.responsive');
            Route::get('/tables/editable', [TablesController::class, 'editable'])->name('tables.editable');

// Charts Routes
            Route::get('/charts/apex', [ChartsController::class, 'apex'])->name('charts.apex');
            Route::get('/charts/chartjs', [ChartsController::class, 'chartjs'])->name('charts.chartjs');
            Route::get('/charts/flot', [ChartsController::class, 'flot'])->name('charts.flot');
            Route::get('/charts/knob', [ChartsController::class, 'knob'])->name('charts.knob');
            Route::get('/charts/sparkline', [ChartsController::class, 'sparkline'])->name('charts.sparkline');

// Icons Routes
            Route::get('/icons/remix', [IconsController::class, 'remix'])->name('icons.remix');
            Route::get('/icons/materialdesign', [IconsController::class, 'materialdesign'])->name('icons.materialdesign');
            Route::get('/icons/dripicons', [IconsController::class, 'dripicons'])->name('icons.dripicons');
            Route::get('/icons/fontawesome', [IconsController::class, 'fontawesome'])->name('icons.fontawesome');

// Maps Routes
            Route::get('/maps/google', [MapsController::class, 'google'])->name('maps.google');
            Route::get('/maps/vector', [MapsController::class, 'vector'])->name('maps.vector');
        });

    });
Route::group(
    ['prefix' => LaravelLocalization::setLocale(), 'middleware' => [
        'localeSessionRedirect',
        'localizationRedirect',
        'localeViewPath',
    ]],
    function () {
        Route::middleware(['auth'])->group(function () {
            Route::post('/categories/update-tree', [CategoryController::class, 'updateTree'])->name('categories.update-tree');
            Route::post('/categories/clone-all', [CategoryController::class, 'cloneAll'])->name('categories.cloneAll');
            Route::get('/categories/get-all', [CategoryController::class, 'getAllCategories'])->name('categories.getAllCategories');

            Route::get('profile', [UserController::class, 'getProfile'])->name('profile');
            Route::post('update-profile', [UserController::class, 'updateProfile'])->name('update-profile');

            Route::resource('mobile-ads', MobileAdController::class);
            Route::resource('featured-packages', FeaturePackageController::class);
            Route::resource('free-vouchers', VoucherController::class);
            Route::POST('/free-vouchers/{id}/toggle-status', [VoucherController::class, 'toggleStatus'])->name('free-vouchers.toggle');

            Route::get('/change-country/{id}', function ($id) {
                session(['country_id' => $id]);
                return back();
            })->name('change.country');
            Route::patch('/ads/{ad}/toggle-status', [AdController::class, 'toggleStatus'])->name('ads.toggleStatus');

            Route::get('/dashboard', [DashboardController::class, 'index'])->name('home');
            Route::resource('cities', CityController::class);
            Route::resource('countries', CountryController::class);
            // Route::resource('permissions', PermissionController::class);

            Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
            Route::post('/admins/{admin}/permissions', [PermissionController::class, 'updatePermissions'])->name('admin.permissions.update');

            Route::resource('roles', RoleController::class);
            Route::resource('states', StateController::class);
            Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
            Route::get('terms-conditions', [TermsController::class, 'showTerms']);
            Route::get('terms', [TermsController::class, 'edit'])->name('term.edit');
            Route::put('terms', [TermsController::class, 'update'])->name('terms.update');
            Route::resource('contact-us', ContactUsController::class);
            Route::resource('types', TypeContactUsController::class);
            Route::resource('users', UserController::class);
            Route::resource('ads', AdController::class);
            Route::patch('/ads/{id}/disable', [AdController::class, 'disable'])->name('ads.disable');
            Route::patch('/ads/{id}/block', [AdController::class, 'block'])->name('ads.block');

            Route::resource('report-categories', AdReportCategoryController::class);
            Route::resource('notifications', NotificationController::class);
            Route::patch('users/{user_id}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
            Route::resource('admins', AdminController::class);
            Route::get('/admin/block/{id}', [AdminController::class, 'block'])->name('admin.block');
            Route::get('/admin/unblock/{id}', [AdminController::class, 'unblock'])->name('admin.unblock');

            Route::prefix('admin')->group(function () {
                // Categories Routes

                Route::apiResource('categories', CategoryController::class);
            });

        });

    });
