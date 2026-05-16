<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserBookingSalon; // تأكد من استخدام الموديل الصحيح

class UserBookingController extends Controller
{
    public function show($id)
    {
        $booking = UserBookingSalon::find($id);

        if (!$booking) {
            return abort(404, 'الحجز غير موجود');
        }

        return view('front.bookings.show', compact('booking'));
    }
}
