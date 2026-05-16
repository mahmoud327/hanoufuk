<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل الحجز</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            direction: rtl;
            text-align: center;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            background: #ffffff;
            margin: 30px auto;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        .qr-code {
            margin-top: 20px;
        }
        .logo {
            width: 150px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card-body">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Glowing Logo" class="logo">

            <table class="table table-bordered">
                <tr>
                    <th>رقم الحجز</th>
                    <td>{{$booking->id }}</td>
                </tr>
                <tr>
                    <th>@lang('lang.User')</th>
                    <td>{{ $booking->user->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>@lang('lang.Service')</th>
                    <td>{{ $booking->services->pluck('name')->join(', ') }}</td>
                </tr>
                <tr>
                    <th>@lang('lang.Salon')</th>
                    <td>{{ $booking->salon->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>@lang('lang.Staff')</th>
                    <td>{{ $booking->staff->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>@lang('lang.Price')</th>
                    <td>{{ $booking->price }}</td>
                </tr>
                {{-- <tr>
                    <th>@lang('lang.Status')</th>
                    <td>{{ $booking->status }}</td>
                </tr> --}}
                <tr>
                    <th>@lang('lang.Notes')</th>
                    <td>{{ $booking->notes }}</td>
                </tr>
                <tr>
                    <th>@lang('lang.Booking Time')</th>
                    <td>{{ $booking->booking_time }}</td>
                </tr>
                <tr>
                    <th>@lang('lang.Booking Date')</th>
                    <td>{{ $booking->booking_date }}</td>
                </tr>
                <tr>
                    <th>QR Code</th>
                    <td><img src="{{ $booking->qrCodeImage() }}" alt="QR Code" width="100" height="100"></td>
                </tr>
            </table>


        </div>
    </div>
</body>
</html>
