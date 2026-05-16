<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request, $id = null)
    {
        if (! empty(auth()->user()->brand_name)) {
            $brandId = auth()->user()->brand_id;

            $orders = Order::whereHas('orderDetails.product', function ($query) use ($brandId) {
                $query->where('brand_id', $brandId);
            })
                ->with(['orderDetails', 'user'])
                ->latest()
                ->get();
        } else {
            $orders = Order::latest()
                ->with(['orderDetails', 'user'])->get();
        }

        return view('orders.index', compact('orders'));
    }

    public function publicView($id)
    {
        $order = Order::with('orderDetails.product', 'user')->findOrFail($id);

        // // لو عايز تتحقق إن اللي بيشوف هو صاحب الطلب بس:
        // if (auth()->check() && auth()->id() !== $order->user_id) {
        //     abort(403, 'غير مسموح لك بمشاهدة هذا الطلب');
        // }

        return view('orders.public-view', compact('order'));
    }

    public function show($id)
    {
        $order = Order::with(['orderDetails', 'user'])->findOrFail($id);
        return view('orders.show', compact('order'));
    }

    public function destroy($id)
    {
        Order::findOrFail($id)->delete();
        return back()->with('message', __('lang.data_deleted'));
    }
    public function updateStatus(Request $request, $id)
    {
        $order         = Order::findOrFail($id);
        $order->status = $request->status;
        $order->date   = $request->date;
        $order->save();

        $message = '';
        switch ($order->status) {
            case 0:
                $message = 'طلبك قيد التنفيذ.';
                break;
            case 1:
                $message = 'طلبك تم تنفيذه بنجاح.';
                break;
            case 2:
                $message = 'طلبك قد تم إلغاؤه.';
                break;
            case 3:
                $message = 'طلبك قد تم شحنه.';
                break;
            case 4:
                $message = 'طلبك تم استلامه.';
                break;
            default:
                $message = 'تم تحديث حالة طلبك.';
                break;
        }
        $phone = $order->user->phone;
        sendSms($phone, $message);

        return back()->with('message', __('lang.updated'));
    }

}
