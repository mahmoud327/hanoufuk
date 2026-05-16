<?php

namespace App\Http\Controllers;

use App\Services\BookingService;
use App\Services\OrderService;
use App\Services\SalonBookingService; // ✅ أضفها
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    protected OrderService $orderService;
    protected BookingService $salonBookingService;

    public function __construct(OrderService $orderService, BookingService $salonBookingService)
    {
        $this->orderService = $orderService;
        $this->salonBookingService = $salonBookingService;
    }

    public function success(Request $request)
    {
        $trackId = $request->route('trackId') ?? $request->get('trackId');

        if (str_starts_with($trackId, 'SRV')) {
            $booking = $this->salonBookingService->findBookingByTrackId($trackId);
            if ($booking) {
                $this->salonBookingService->handleBookingSuccess($booking);
                return view('payments.thank-you', compact('booking'));
            }
        } else {
            $order = $this->orderService->findOrderByTrackId($trackId);
            if ($order) {
                $this->orderService->handleOrderSuccess($order);
                return view('payments.thank-you', compact('order'));
            }
        }

        return redirect()->route('payment.failed');
    }

    public function cancel(Request $request)
    {
        

        return redirect()->route('payment.failed');
    }

    public function notification(Request $request)
    {
        \Log::info('Tamara Notification:', $request->all());

        $trackId = $request->route('trackId') ?? $request->get('order_reference_id');
        $status  = $request->get('order_status');

        if (str_starts_with($trackId, 'SRV')) {
            $booking = $this->salonBookingService->findBookingByTrackId($trackId);
            if ($booking && $status === 'authorised') {
                $this->salonBookingService->handleBookingSuccess($booking);
            }
        } else {
            $order = $this->orderService->findOrderByTrackId($trackId);
            if ($order && $status === 'authorised') {
                $this->orderService->handleOrderSuccess($order);
            }
        }

        return response()->json(['status' => 'ok']);
    }
}
