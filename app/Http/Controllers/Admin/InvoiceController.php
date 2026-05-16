<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ServiceUserBooking;
use App\Models\UserBookingSalon;
use niklasravnsborg\LaravelPdf\Facades\Pdf as FacadesPdf;

class InvoiceController extends Controller
{
    public function downloadBookingInvoice($id)
    {
        $booking = UserBookingSalon::findOrFail($id);

        $serviceBookings = ServiceUserBooking::with(['service', 'staff'])
            ->where('user_booking_salon_id', $booking->id)
            ->get();

        $data = [
            'booking'         => $booking,
            'serviceBookings' => $serviceBookings,
        ];

        $pdf = FacadesPdf::loadView('invoices.booking', $data);

        return $pdf->stream("invoice-{$booking->id}.pdf");
    }
    public function downloadProductInvoice($orderId)
    {
        $order = Order::with(['user', 'orderDetails.product'])->findOrFail($orderId);
        $pdf   = FacadesPdf::loadView('invoices.product', compact('order'));
        return $pdf->stream("product_invoice_-{$order->id}.pdf");

    }

}
