<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>تفاصيل الطلب - Glowing</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cal+Sans&family=Merriweather:wght@300;700&family=Fleur+De+Leah&display=swap"
        rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/favicon-96x96.png" sizes="96x96" />

    <style>
        html,
        body {
            margin: 0;
            padding: 0;
            font-family: "Cal Sans", sans-serif;
            background: url('/background.jpg') no-repeat center center/cover;
            min-height: 100vh;
            color: black;
            direction: rtl;
            overflow-x: hidden; /* يمنع السكرول الجانبي */
        }

        .overlay {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
            text-align: center;
        }

        .logo {
            max-width: 160px;
            margin: 15px auto;
        }

        .card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 25px;
            width: 95%;
            max-width: 800px;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.4);
        }

        .card h2 {
            text-align: center;
            margin-bottom: 20px;
            font-family: "Merriweather", serif;
            font-size: 22px;
            color: #000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table th,
        table td {
            padding: 10px;
            border: 1px solid rgba(0, 0, 0, 0.3);
            text-align: center;
        }

        table th {
            background: rgba(0, 0, 0, 0.05);
        }

        .summary p {
            margin: 8px 0;
            font-size: 16px;
            color: #000;
        }

        .qr {
            text-align: center;
            margin-top: 20px;
        }

        .qr img {
            height: 160px;
        }

        .qr p {
            margin-top: 10px;
            font-size: 14px;
            color: #000;
        }
    </style>
</head>

<body>
    <div class="overlay">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo">

        <div class="card">
            <h2>تفاصيل الطلب</h2>
            <p><strong>تاريخ الإنشاء:</strong> {{ $order->created_at->format('d M, Y') }}</p>

            <div class="summary" style="
    margin-left: 100px;

">
                <p><strong>العميل:</strong> {{ optional($order->user)->name }}</p>
                <p><strong>رقم الهاتف:</strong> {{ optional($order->user)->phone }}</p>
                <p><strong>الحالة:</strong> {{ $order->status_text }}</p>
            </div>

            {{-- جدول المنتجات --}}
            <table>
                <thead>
                    <tr>
                        <th>المنتج</th>
                        <th>الكمية</th>
                        <th>السعر</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->orderDetails as $detail)
                        <tr>
                            <td>{{ $detail->product->name ?? '-' }}</td>
                            <td>{{ $detail->qty }}</td>
                            <td>{{ number_format($detail->price, 2) }} ريال</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <p style="    margin-right: 150px;"> <strong>إجمالي الطلب:</strong> {{ number_format($order->total, 2) }} ريال</p>

            {{-- QR Code --}}
            <div class="qr">
                <img src="{{ $order->qrCodeImage() }}" alt="QR Code">
                <p>امسح الكود لعرض تفاصيل الطلب</p>
            </div>
        </div>
    </div>
</body>

</html>
