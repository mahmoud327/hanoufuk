<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Category;
use App\Models\ContactUs;
use App\Models\User;

class HomeController extends Controller
{
    //
    public function index()
    {
        $usersCount      = User::count();
        $categoriesCount = Category::count();
        $bookingCount    = Booking::count();
        $contactCount    = ContactUs::count();

        // مثال لإحصائيات Bookings اليومية
        $bookingStats = Booking::selectRaw('DAYOFWEEK(created_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->orderBy('day')
            ->pluck('total')
            ->toArray();

        $bookingLabels = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

        return view('website.home', compact(
            'usersCount', 'categoriesCount', 'bookingCount', 'contactCount',
            'bookingStats', 'bookingLabels'
        ));
    }

}
