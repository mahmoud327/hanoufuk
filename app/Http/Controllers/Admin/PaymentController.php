<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethodEnum;
use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\User;
use App\Models\UserBookingSalon;
use App\Models\UserCoupon;
use App\Notifications\PaymentNotification;
use App\Notifications\UserBookingNotification;
use App\Services\TapPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{

    public function pay(Request $request)
    {
        $payment_method = PaymentMethod::find($request->payment_method_id);
        $order = Order::where('user_id', auth()->id())->with(['orderDetails', 'orderDetails.product'])
            ->withoutGlobalScope('is_temp')->whereNotNull("is_temp")
            ->first();

        $order['price'] = $order->total;
        $auth_user = auth()->user();
        $payment_response = match ($payment_method->name) {
            PaymentMethodEnum::MADA => $this->tapPayment($auth_user, $order, $payment_method),
            PaymentMethodEnum::STC_PAY => $this->tapPayment($auth_user, $order, $payment_method),
            PaymentMethodEnum::TABBY => $this->tapPayment($auth_user, $order, $payment_method),
            PaymentMethodEnum::APPLE_PAY => $this->applePay($auth_user, $order, $payment_method),
            default => $this->tapPayment($auth_user, $order, $payment_method),
        };
        return responseSuccess([
            'url' => $payment_response["url"],
        ], 'booking sucsefully');
    }
    public function tapPayment($user, $order, $payment_method, $is_booking = 0)
    {
        $src = 'src_all';
        if ($payment_method->name == PaymentMethodEnum::STC_PAY) {
            $src = 'src_sa.stcpay';
        }
        if($payment_method->name == PaymentMethodEnum::TABBY)
        {
            $src = 'src_tabby.installement';
        }
        $tap = new \App\Services\TapPayment();
        $meta_data = ['user_id' => $user->id, 'order_id' => $order->id, 'is_booking' => $is_booking,'coupon_code'=>request()->coupon_code];
        $response = $tap->pay($order->price, $order, $user, $src, $meta_data);
        if ($payment_method->name == PaymentMethodEnum::STC_PAY) {
            $responseData = $response->getData(true);
            $url = route('stc.view', ['charge_id' => $responseData['id']]);
        } else {
            $responseData = $response->getData(true);
            $url = $responseData['transaction']['url'];
        }
        return ['url' => $url];
    }

    public function callback(Request $request)
    {

        if($request->type == 'applePay')
        {
            if($this->orderCallBackApplePay($request))
            {
                return redirect()->route('payment.success');
            }else{
                return redirect()->route('payment.failed');
            }
        }
        $tap = new \App\Services\TapPayment();
        $data = $tap->verify($request);
        $type = '';
        if (isset($data['process_data']['metadata']['type'])) {
            $type = $data['process_data']['metadata']['type'];
        }
        if ($request->type == "stc") {
            $type = "stc";
        }
        switch ($type) {

            case 'credit':
                if ($this->credit($data)) {
                    return redirect()->route('payment.success');
                } else {
                    return redirect()->route('payment.failed');
                }
                break;
            case 'stc':
                if ($this->stc($request)) {
                    return redirect()->route('payment.success');
                } else {
                    return redirect()->route('payment.failed');
                }
                break;
            default:
                return 'Unknown transaction type.';
        }
    }

    public function callbackApplePayBooking(Request $request)
    {

        if($request->type == 'applePay')
        {
            if($this->applePayCallBack($request))
            {
                return redirect()->route('payment.success');
            }else{
                return redirect()->route('payment.failed');
            }
        }
        $tap = new \App\Services\TapPayment();
        $data = $tap->verify($request);
        $type = '';
        if (isset($data['process_data']['metadata']['type'])) {
            $type = $data['process_data']['metadata']['type'];
        }
        if ($request->type == "stc") {
            $type = "stc";
        }
        switch ($type) {

            case 'credit':
                if ($this->credit($data)) {
                    return redirect()->route('payment.success');
                } else {
                    return redirect()->route('payment.failed');
                }
                break;
            case 'stc':
                if ($this->stc($request)) {
                    return redirect()->route('payment.success');
                } else {
                    return redirect()->route('payment.failed');
                }
                break;
            default:
                return 'Unknown transaction type.';
        }
    }
    public function credit($data)
    {
        $is_booking = $data['process_data']['metadata']['is_booking'];
        if ($is_booking) {
            $order = UserBookingSalon::withoutGlobalScope('is_temp')->find((int) $data['process_data']['metadata']['order_id']);
        } else {
            $order = Order::withoutGlobalScope('is_temp')->find((int) $data['process_data']['metadata']['order_id']);
        }
        $user = User::find($data['process_data']['metadata']['user_id']);
        $coupon_code = User::find($data['process_data']['metadata']['coupon_code']);

        if($coupon_code){
           $coupon= Coupon::where('code',$coupon_code)->first();
            UserCoupon::create([
                'user_id'=>$user->id,
                "coupon_id"=>$coupon->id
            ]);
        }
        $title='Glowing';
        $description='Payment Done  sucessfully';

        if ($data['success'] == true) {
            if ($is_booking) {
                $order->salon->user->notify(new UserBookingNotification($order->booking_time, $order->booking_date));
                notifyByFirebase($title,$description,(array)$order->salon->user->fcm_token);

            }
            $order->update([
                'is_temp' => null,
            ]);
            $user->notify(new PaymentNotification());
            notifyByFirebase($title,$description,(array)$user->fcm_token);


            $this->removeTempOrders($is_booking, $user);
            return true;
        } else {
            return false;
        }
    }
    public function applePayCallBack(Request $request)
    {
        $user = User::find(request()->user_id);
        $order = UserBookingSalon::withoutGlobalScope('is_temp')->find((int)request()->order_id);
        if (request()->status == 'success') {
            $tap = new TapPayment();
            $response = $tap->pay(
               request()->total,
                $order,
                $user,
                'src_sa.applePay',
                [],
               request()->transactionId
            );

            $responseData = $response->getData(true);
            if (isset($responseData['errors'])) {
                return false;
            }

            if (isset($responseData) && $responseData['status'] == 'CAPTURED') {
                $this->removeTempOrders(1, $user);
                return true;
            }
        }

        return false;
    }
    public function orderCallBackApplePay(Request $request)
    {
        $user = User::find(request()->user_id);
        $order = Order::withoutGlobalScope('is_temp')->find((int)request()->order_id);
        if (request()->status == 'success') {
            $tap = new TapPayment();
            $response = $tap->pay(
               request()->total,
                $order,
                $user,
                'src_sa.applePay',
                [],
               request()->transactionId
            );

            $responseData = $response->getData(true);
            if (isset($responseData['errors'])) {
                return false;
            }

            if (isset($responseData) && $responseData['status'] == 'CAPTURED') {
                $this->removeTempOrders(0, $user);
                return true;
            }
        }

        return false;
    }


    public function stc($request)
    {
        $tapApiUrl = "https://api.tap.company/v2/charges/{$request->charge_id}";
        $secretKey = env('TAP_SECRET_KEY');
        $data = [
            "gateway_response" => [
                "name" => "STC_PAY",
                "response" => [
                    "reference" => [
                        "otp" => $request->otp,
                    ],
                ],
            ],
        ];
        $response = Http::withHeaders([
            'Authorization' => "Bearer $secretKey",
            'accept' => 'application/json',
            'content-type' => 'application/json',
        ])->put($tapApiUrl, $data);
        $responseData = $response->json();

        $title='Glowing';
        $description='Payment Done  sucessfully';
        if (isset($responseData['errors'])) {
            return false;
        }
        if ($responseData['status'] == "CAPTURED") {

            $is_booking = $responseData['metadata']['is_booking'];

            if ($is_booking) {
                $order = UserBookingSalon::withoutGlobalScope('is_temp')->find((int) $responseData['metadata']['order_id']);
            } else {
                $order = Order::withoutGlobalScope('is_temp')->find((int) $responseData['metadata']['order_id']);
            }
            $user = User::find($responseData['metadata']['user_id']);


            if ($is_booking) {
                $order->salon->user->notify(new UserBookingNotification($order->booking_time, $order->booking_date));
                notifyByFirebase($title,$description,(array)$order->salon->user->fcm_token);
            }

            $user->notify(new PaymentNotification());
            notifyByFirebase($title,$description,(array)$user->fcm_token);


            $order->update([
                'is_temp' => null,
            ]);

            $this->removeTempOrders($is_booking, $user);
            return true;
        } else {
            return false;
        }
    }

    public function applePay($user, $order, $payment_method,$is_booking=0)
    {

        $requestParams = [
            'total'=>$order['price'],
            'user_id' => $user->id,
            'order_id' => $order->id,
            'name' => $user->name,
            'phone_number' => $user->phone,
            'customer_email' => $user->email,
            'is_booking' => $is_booking,
        ];
        $queryString = http_build_query($requestParams);
        $url = route('applePay') . '?' . $queryString;
        return ['url' => $url];
    }
    public function applePayBooking($user, $order, $payment_method,$is_booking=0)
    {

        $requestParams = [
            'total'=>$order['price'],
            'user_id' => $user->id,
            'order_id' => $order->id,
            'name' => $user->name,
            'phone_number' => $user->phone,
            'customer_email' => $user->email,
            'is_booking' => $is_booking,
        ];
        $queryString = http_build_query($requestParams);
        $url = route('applePayBooking') . '?' . $queryString;
        return ['url' => $url];
    }

    public function removeTempOrders($is_booking, $user)
    {
        if($is_booking==0){
            $userOrders = $user->bookingSalons()->withoutGlobalScope('is_temp')->whereNotNull("is_temp")->delete();
        }
        else{

            $userOrders = $user->orders()->withoutGlobalScope('is_temp')->whereNotNull("is_temp")->delete();
        }
        return true;
    }

}
