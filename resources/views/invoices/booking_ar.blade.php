<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>فاتورة</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'dejavusans';
            background: #fdfcfc;
            color: #5c2d2d;
            direction: rtl;
        }

        .invoice-box {
            width: 100%;
            max-width: 800px;
            margin: 30px auto;
            padding: 30px;
            border: 1px solid #e0dcdc;
            background: #fff;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            text-align: right;
            position: relative;
            z-index: 1;
        }

        .header {
            width: 100%;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .background-logo {
            position: absolute;
            top: 29%;
            right: 25%;
            opacity: 0.05;
            width: 400px;
            z-index: 0;
        }

        hr {
            border: none;
            height: 2px;
            background-color: #702e3d;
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

        .qr {
            text-align: center;
            margin-top: 20px;
        }

        .footer {
            text-align: center;
            background: #702e3d;
            padding: 4px 0;
            color: #fff;
        }

        .footer .footer-icons {
            justify-content: center;
            gap: 30px;
            font-size: 16px;
        }

        .footer .footer-icons i {
            margin-left: 5px;
        }

        .total-container {
            text-align: right;
            margin-top: 15px;
            font-size: 20px;
            font-weight: bold;
            color: #702e3d;
        }

        .total-container img {
            vertical-align: middle;
            margin-right: 5px;
            height: 20px;
        }

        .total-container .currency-icon {
            width: 24px;
            height: auto;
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
            }

            .invoice-box {
                width: 210mm;
                min-height: 297mm;
                margin: 0 auto;
                box-shadow: none;
                border: none;
                page-break-after: avoid;
            }
        }
    </style>
</head>

<body>
    <div class="invoice-box">
        <img src="{{ asset('images/icon.png') }}" class="background-logo" alt="شعار خلفي">
        <table style="width: 100%; margin-bottom: 5px; border-collapse: collapse; border: none;">
            <tr style="border: none;">
                <td style="text-align: right; vertical-align: middle; border: none;">
                    <span style="font-size: 28px; color: #702e3d;">فاتورة</span>
                </td>
                <td style="text-align: left; vertical-align: middle; border: none;">
                    <img src="{{ asset('images/logo.png') }}" alt="الشعار" style="max-height: 60px;">
                </td>
            </tr>
        </table>

        <hr>

        <div class="info">
            <div><strong>معلومات العميل</strong></div>
            <div>{{ $booking->user->name ?? 'لا يوجد' }}</div>
            <div>{{ $booking->user->phone ?? 'لا يوجد' }}</div>
        </div>

        <div class="customer">
            <div><strong>اسم الصالون</strong></div>
            <div>{{ $booking->salon->name ?? 'لا يوجد' }}</div>
        </div>

        <div>رقم الفاتورة: {{ $booking->id }}</div>

        <table>
            <thead>
                <tr>
                    <th>نوع الخدمة</th>
                    <th>التاريخ</th>
                    <th>الوقت</th>
                    <th>الموظف</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($serviceBookings as $sb)
                    <tr>
                        <td>{{ optional($sb->service)->type }}</td>
                        <td>{{ $sb->booking_date }}</td>
                        <td>{{ \Carbon\Carbon::createFromFormat('H:i', $sb->booking_time)->format('h:i A') }}</td>
                        <td>{{ optional($sb->staff)->name }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total-container">
            <span>الإجمالي:</span>
            <span class="total-amount">{{ $booking->price }}</span>
            <img src="{{ asset('images/Sa.png') }}" alt="العملة" class="currency-icon" />
        </div>

        <div class="qr" style="margin-bottom: 40px;">
            <div style="margin-bottom: 10px;">امسح رمز QR لمشاركة الحجز</div>
            <img src="{{ $booking->qrCodeImage() }}" alt="رمز QR" />
        </div>

        <div class="footer">
            <div class="fw-bold mb-2">Glowing Spa & Beauty © 2025</div>
            <div class="footer-icons">
                <span>
                    <i class="fab fa-whatsapp"></i>
                    <a href="https://wa.me/966594922228" target="_blank" style="color: inherit; text-decoration: none;">
                        واتساب: 966594922228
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
    </div>
</body>

</html>
