<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Category;
use App\Models\Booking;
use App\Models\ContactUs;
use App\Models\Institute;
use App\Models\Trip;
use App\Models\TripItem;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // ===== احصائيات عامة =====
        $usersCount       = User::count();          // عدد المستخدمين
        $categoryCount    = Category::count();      // عدد الفئات العامة
        $bookingCount     = Booking::count();       // عدد الحجوزات
        $contactUsCount   = ContactUs::count();     // رسائل التواصل
        $institutesCount  = Institute::count(); // عدد المعاهد
        $tripsCount       = Trip::count();          // عدد الرحلات
        $tripItemsCount   = TripItem::count();      // عدد عناصر الرحلات

        // بيانات الرسم البياني للحجوزات على أساس الشهر الحالي
        $months = [];
        $bookingData = [];
        for ($i = 1; $i <= 12; $i++) {
            $months[] = date('F', mktime(0,0,0,$i,1));
            $bookingData[] = Booking::whereMonth('created_at', $i)->count();
        }

        return view('home', compact(
            'usersCount',
            'categoryCount',
            'bookingCount',
            'contactUsCount',
            'institutesCount',
            'tripsCount',
            'tripItemsCount',
            'months',
            'bookingData'
        ));
    }
}
