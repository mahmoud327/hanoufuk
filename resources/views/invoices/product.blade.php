<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>فاتورة طلب</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        html,
        body {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: 'Tajawal', sans-serif;
            background: #fdfcfc;
            color: #5c2d2d;
            direction: rtl;
        }

        .invoice-box {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            padding: 10px;
            padding-top: 5px;
            border: 1px solid #e0dcdc;
            background-size: 800px;
            margin-top: 20px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            text-align: right;
            position: relative;
            min-height: 95vh;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #702e3d;
            padding-bottom: 10px;
            direction: rtl;
        }

        .title {
            font-size: 32px;
            font-weight: bold;
            color: #702e3d;
        }

        .logo img {
            max-height: 60px;
        }

        .info,
        .customer {
            margin: 20px 0;
        }

        .info div,
        .customer div {
            line-height: 1.8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border: 1px solid #702e3d;
        }

        table th,
        table td {
            border: 1px solid #702e3d;
            padding: 10px;
            text-align: center;
        }

        table th {
            background: #702e3d;
            color: white;
            font-weight: bold;
        }

        /* ✅ QR ثابت فوق الفوتر مباشرة */
        .qr {
            text-align: center;
            position: fixed;
            bottom: 150px; /* المسافة بين الفوتر والـ QR */
            left: 0;
                transform: translateY(-25px); /* ✅ يرفعها فوق الفوتر سنة بسيطة */

            right: 0;
        }

        /* ✅ الفوتر ثابت في أسفل الصفحة */
        .footer {
            text-align: center;
            background: #702e3d;
            padding: 5px 0;
            color: #fff;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            width: 100%;
        }

        .footer .footer-icons {
            justify-content: center;
            gap: 30px;
            font-size: 16px;
        }

        .footer .footer-icons i {
            margin-left: 5px;
        }

        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            html,
            body {
                height: 100%;
                overflow: hidden;
                margin: 0;
                padding: 0;
            }

            .invoice-box {
                width: 210mm;
                height: 297mm; /* A4 */
                margin: 0 auto;
                box-shadow: none;
                border: none;
                page-break-after: avoid;
                margin-top: 0;
                min-height: 297mm;
            }

            .qr {
                position: fixed;
                bottom: 80px; /* تبقى فوق الفوتر حتى بالطباعة */
                left: 0;
                right: 0;
            }

            .footer {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                width: 100%;
            }
        }

        .total-container {
            text-align: right;
            margin-top: 15px;
            font-size: 20px;
            font-weight: bold;
            color: #702e3d;
        }

        .total-container .currency-icon {
            width: 10px;
            height: auto;
        }

        .content-wrapper {
            padding-bottom: 80px;
        }
    </style>
</head>

<body>
    <div class="invoice-box">
        <div class="content-wrapper">
            <table style="width: 100%; margin-bottom: 5px; border-collapse: collapse; border: none;">
                <tr style="border: none;">
                    <td style="text-align: right; vertical-align: middle; border: none;">
                        <span style="font-size: 28px; color: #702e3d;">فاتورة</span>
                    </td>
                    <td style="text-align: left; vertical-align: middle; border: none;">
                        <img src="{{ public_path('images/logo.png') }}" alt="Logo" style="max-height: 60px;">
                    </td>
                </tr>
            </table>
            <hr style="border: 1px solid #702e3d; margin: 0;">

            <div class="info">
                <div><strong>بيانات العميل</strong></div>
                <div>{{ $order->user->name ?? '---' }}</div>
                <div>{{ $order->user->phone ?? '---' }}</div>
            </div>

            <div class="customer">
                <div><strong>رقم الطلب</strong></div>
                <div>{{ $order->id }}</div>
            </div>

            <div>تاريخ الطلب: {{ $order->created_at->format('d-m-Y') }}</div>

            <table>
                <thead>
                    <tr>
                        <th>المنتج</th>
                        <th>الكمية</th>
                        <th>السعر</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->orderDetails as $item)
                        <tr>
                            <td>{{ $item->product->name ?? '---' }}</td>
                            <td>{{ $item->qty }}</td>
                            <td>{{ $item->product->price ?? '---' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="total-container" style="text-align: left; margin-left: 60px;">
                <div>الإجمالي: {{ $order->total }}
                    <img src="{{ public_path('images/Sa.png') }}" alt="عملة" class="currency-icon" width="20px" />
                </div>
                <div>الخصم: {{ $order->discount }}
                    <img src="{{ public_path('images/Sa.png') }}" alt="عملة" class="currency-icon" width="20px" />
                </div>
                <div>الصافي: {{ $order->subtotal }}
                    <img src="{{ public_path('images/Sa.png') }}" alt="عملة" class="currency-icon" width="20px" />
                </div>
            </div>
        </div>
    </div>

    <!-- ✅ QR فوق الفوتر -->
    <div class="qr">
        <div style="margin-bottom: 30px;">امسح QR لمتابعة الطلب</div>
        <img src="{{ $order->qrCodeImage() }}" alt="QR Code" width="60" height="60" />
    </div>

    <!-- ✅ Footer ثابت أسفل الصفحة -->
    <div class="footer">
        <div class="fw-bold mb-2">Glowing Store © {{ now()->year }}</div>
        <div class="footer-icons">
            <span>
                <i class="fab fa-whatsapp"></i>
                <a href="https://wa.me/966594922228" target="_blank" style="color: inherit; text-decoration: none;">
                    للتواصل عبر واتساب: 966594922228
                </a>
            </span>
            <span>
                <a href="https://glowing.app" target="_blank"
                    style="color: inherit; text-decoration: none; margin-right: 5px;">
                    glowing.app
                </a>
                <i class="fas fa-globe"></i>
            </span>
        </div>
    </div>
</body>
</html>
