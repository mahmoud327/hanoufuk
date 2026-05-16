<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ServiceUserBooking;
use App\Models\User;
use App\Models\UserBookingSalon;
use Illuminate\Http\Request;

class SalonBookingController extends Controller
{
    public function index(Request $request, $id = null)
    {
        if (auth()->user()->hasRole('salon')) {
            $bookings = UserBookingSalon::where('salon_id', auth()->user()->salon_id)
                ->with(['services', 'user'])
                ->latest()->get();
        } else {
            $bookings = UserBookingSalon::latest()->with(['services', 'user'])->get();
        }
        return view('bookings.index', compact('bookings'));
    }

    public function show($id)
    {
        $booking = UserBookingSalon::with(['user', 'services', 'salon', 'staff'])->findOrFail($id);

        $serviceBookings = ServiceUserBooking::with(['service', 'staff'])
            ->where('user_booking_salon_id', $booking->id)
            ->get();

        return view('bookings.show', compact('booking','serviceBookings'));
    }
    public function changeStatus($id)
    {
        $booking = UserBookingSalon::findOrFail($id);
        $booking->update(['status' => 1]);
        return back()->with('message', 'تم انهاء الخدمه بنجاح');

    }

    public function destroy($id)
    {
        $admin = UserBookingSalon::findOrFail($id)->delete();
        return back()->with('message', __('lang.data_deleted'));
    }

}
