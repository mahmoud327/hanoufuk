<?php

use App\Http\Controllers\Api\AboutUsController;
use App\Http\Controllers\Api\AreaController;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Auth\ResetPasswordController;
use App\Http\Controllers\Api\BannerController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ContactUsController;
use App\Http\Controllers\Api\CountryController;
use App\Http\Controllers\Api\EducationalConsultationController;
use App\Http\Controllers\Api\EducationalCourseController;
use App\Http\Controllers\Api\EducationalOfferController;
use App\Http\Controllers\Api\EducationalTripController;
use App\Http\Controllers\Api\User\UserController;
use App\Http\Controllers\Api\InstituteOfferController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Middleware\LanguageMiddleware;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\TripCategoryController;
use App\Http\Controllers\Api\TripController;
use App\Http\Controllers\Api\TripItemController;
use App\Http\Controllers\Api\BookingController;
use App\Models\Course;
use App\Http\Controllers\Api\InstituteController;
use App\Http\Controllers\Api\PreferredTimeController;

use App\Http\Controllers\Api\FaqController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\PaymentMethodController;
use App\Http\Controllers\Api\DegreeStudyController;
use App\Models\Institute;
use App\Models\EnglishCountryside;

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
 */
 
 
 
 

Route::post('english-countrysides', function(Request $request){

    $request->validate([
        'name_en'        => 'required|string',
        'name_ar'        => 'required|string',
        'category_id'    => 'nullable|exists:categories,id',
        'main_image'     => 'nullable|image|max:2048',
        'gallery.*'      => 'nullable|image|max:2048',
    ]);

    // إنشاء العنصر الجديد مع الترجمة
  $countryside = new EnglishCountryside();
$countryside->setTranslations('name', [
    'en' => $request->name_en,
    'ar' => $request->name_ar,
]);

$countryside->category_id = $request->category_id;
$countryside->save();

    // رفع الصورة الرئيسية
    if ($request->hasFile('main_image')) {
        $countryside->addMediaFromRequest('main_image')->toMediaCollection('countryside_image');
    }

        refreshPublicStorage();


    return response()->json([
        'status'  => true,
        'message' => 'English Countryside created successfully',
        'data'    => [
            'id' => $countryside->id,
            'name' => $countryside->getTranslations('name'),
            'category_id' => $countryside->category_id,
            'main_image' => $countryside->getFirstMediaUrl('countryside_image'),
            'gallery' => $galleryUrls,
        ],
    ]);
});



Route::post('/trip-item/create', function (Request $request) {
    
        $data = $request->validate([
        'title'            => 'required|array',
        'title.ar'         => 'required|string|max:255',
        'title.en'         => 'required|string|max:255',
        'hours'            => 'required|integer',
        'price'            => 'required|numeric',
        'is_new'           => 'boolean',
        'image'            => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);
    

    // ✅ 1️⃣ إنشاء الرحلة الجديدة
     $course = Course::create([
        'title'  => $data['title'], // ⚡ يدعم الترجمة تلقائياً
        'hours'  => $data['hours'],
        'price'  => $data['price'],
        'is_new' => $data['is_new'] ?? false,
    ]);

    // رفع الصورة Spatie Media
    if ($request->hasFile('image')) {
        $course->addMediaFromRequest('image')->toMediaCollection('courses');
    }
        refreshPublicStorage();


    // ✅ 3️⃣ إعادة الرابط مباشرة
    return response()->json([
        'message' => 'Trip item created successfully!',
        'trip'    => $course,
    ]);
});


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
####### auth #########
Route::group(['prefix' => 'auth'], function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('verify-mobile-sms', [AuthController::class, 'verifyMobileSms']);
    Route::post('send-otp', [AuthController::class, 'sendOtp']);
    Route::post('rest-password', [AuthController::class, 'sendOtp']);
    Route::post('new-password', [ResetPasswordController::class, 'newPassword']);
    Route::post('verify-otp', [AuthController::class, 'verifyOtp']);
    Route::post('verify-otp-password', [ResetPasswordController::class, 'verifyOtpPassword']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
    });
    Route::post('resend-otp', [AuthController::class, 'resendOtp']);
});
Route::middleware([LanguageMiddleware::class])->group(function () {
      Route::apiResource('institutes',InstituteController::class );
Route::get('institute-offers', [InstituteController::class, 'offers']);
Route::get('institute-offers/{id}', [InstituteController::class, 'show']);


Route::get(
    'institutes/{institute}/offers',
    [InstituteOfferController::class, 'instituteOffers']
);
    Route::get('countries', [CountryController::class, 'index']);
    Route::get('states', [CountryController::class, 'getStates']);
    Route::get('cities', [CountryController::class, 'getCities']);
    Route::get('banners', [BannerController::class, 'index']);
    Route::post('banners', [BannerController::class, 'store']);
        Route::get('faqs', [FaqController::class, 'index']);
Route::get('/stats/bookings-top', [\App\Http\Controllers\Api\BookingStatsController::class, 'all']);


    Route::get('areas', [AreaController::class, 'index']);
    Route::get('about-us', [AboutUsController::class, 'index']);
    Route::get('categories', [CategoryController::class, 'index']);
        Route::post('categories', [CategoryController::class, 'store']);

    Route::post('contact-us', [ContactUsController::class, 'store']);
      Route::get('trips', [TripController::class, 'index']);
            Route::get('courses', [CourseController::class, 'index']);
            Route::get('short-courses', [CourseController::class, 'shortCourses']);
Route::get('preferred-times', [PreferredTimeController::class, 'index']);
    Route::get('payment-methods', [PaymentMethodController::class, 'index']);
    Route::get('degree-study', [DegreeStudyController::class, 'index']);
Route::get('/english-countryside', [\App\Http\Controllers\Api\EnglishCountrysideController::class,'index']);
Route::get('/english-countryside/{id}', [\App\Http\Controllers\Api\EnglishCountrysideController::class,'show']);
Route::post('/english-countryside', [\App\Http\Controllers\Api\EnglishCountrysideController::class,'store']);

        Route::get('categories-trips', [TripCategoryController::class, 'index']);
        Route::get('trip-items', [TripItemController::class, 'index']); // filters
    Route::get('educational-offers', [EducationalOfferController::class, 'index']);
    Route::get('educational-trips', [EducationalTripController::class, 'index']);
    Route::get('educational-courses', [EducationalCourseController::class, 'index']);
    Route::get('educational-consultations', [EducationalConsultationController::class, 'index']);
    Route::get('settings', [ContactUsController::class, 'getSetting']);
    Route::middleware('auth:sanctum')->group(function () {
          Route::post('notifications', [NotificationController::class, 'index']);
    Route::post('notifications/{id}/read', [NotificationController::class, 'markAsRead']);
        Route::delete('delete-account', [UserController::class, 'deleteAccount']);
Route::post('/booking', [BookingController::class, 'store']);
Route::post('/bookings', [BookingController::class, 'index']);
Route::post('/bookings/{id}', [BookingController::class, 'show']);
Route::delete('/bookings/{id}', [BookingController::class, 'destroy']);

        Route::get('profile-info', [UserController::class, 'profileInfo']);
        Route::post('update-profile', [UserController::class, 'updateProfile']);
    });
});
