<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Notifications\BookingStatusChangedNotification;

class BookingController extends Controller
{
public function index(Request $request)
{
    // قراءة الفلاتر من الريكوست
    $status     = $request->get('status');
    $statusName = $request->get('status_name');
    $fromDate   = $request->get('from_date');
    $toDate     = $request->get('to_date');
    $categoryId = $request->get('category_id');
    $userId     = $request->get('user_id');

    // تحويل status_name إلى status key إذا تم تمريره
    if ($statusName !== null) {
        $status = array_search($statusName, config('booking.statuses'));
    }

    // بناء الـ query الأساسي
    $bookingsQuery = Booking::with('category', 'user')
        ->when($status !== null, fn($q) => $q->where('status', $status))
        ->when($fromDate, fn($q) => $q->whereDate('created_at', '>=', $fromDate))
        ->when($toDate, fn($q) => $q->whereDate('created_at', '<=', $toDate))
        ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
        ->when($userId, fn($q) => $q->where('user_id', $userId));

    // عدد الحجوزات بعد الفلترة بالكامل
    $bookingsCount = $bookingsQuery->count();

    // الحصول على البيانات مع Pagination وحفظ الفلاتر في روابط الصفحات
    $bookings = $bookingsQuery->latest()->paginate(10)
        ->appends($request->all());

    // جمع الحالات بدون تكرار للعرض في الفلتر
    $uniqueStatuses = collect(config('booking.statuses'))->unique();

    // جميع التصنيفات والمستخدمين للفلتر
    $categories = \App\Models\Category::all();
    $users = \App\Models\User::all();

    // تمرير البيانات للـ view
    return view('bookings.index', compact(
        'bookings',
        'uniqueStatuses',
        'categories',
        'users',
        'bookingsCount',
        'status',
        'statusName',
        'fromDate',
        'toDate',
        'categoryId',
        'userId'
    ));
}

    public function show($id)
    {
        $booking = Booking::latest()
            ->with('category')
            ->find($id);
        return view('bookings.show', compact('booking'));
    }

    public function destroy($id)
    {
        $category = Booking::findOrFail($id)->delete();
        return back()->with('message', __('lang.data_deleted'));
    }
public function changeStatus(Request $request, Booking $booking)
{
    $booking->update([
        'status' => $request->status,
    ]);

    $user = $booking->user;

    if ($user && $user->fcm_token) {

        $title = __('lang.Booking Status Updated');

        $body = __('lang.Your booking # :id status changed to: :status', [
        'id' => $booking->id,
        'status' => $booking->status_text
    ]);


        // Firebase
        notifyByFirebase($title, $body, [$user->fcm_token]);

        // Database notification
        $user->notify(
            new BookingStatusChangedNotification($booking, $booking->status_text)
        );
    }

    return back()->with('success', __('lang.Status updated successfully'));
}


}
