<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>فاتورة</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@200;300;400;500;700;800;900&display=swap"
        rel="stylesheet">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <style>
        body {
            min-height: 100vh;
            margin: 0;

            font-family: 'Tajawal', sans-serif;
            background: #fdfcfc;
            color: #5c2d2d;
            direction: rtl;
        }


        #actions-container {
            position: fixed;
            bottom: 20px;
            left: 20px;
            z-index: 1000;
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

            transform: translate(-50%, -50%);
            /* يحرك العنصر لنص الشاشة */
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
            display: flex;
            justify-content: center;
            gap: 30px;
            font-size: 16px;
        }

        .footer .footer-icons i {
            margin-left: 5px;
        }

        .total-container {
            text-align: right !important;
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

        @media only screen and (max-width: 500px) {
            .background-logo {
                width: 200px;
            }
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

            #actions-container {
                display: none;
            }
        }
    </style>
</head>

<body>


    <div class="invoice-box" id="invoice-to-print">

        <table style="width: 100%; margin-bottom: 5px; border-collapse: collapse; border: none;">
            <tr style="border: none;">
                <td style="text-align: right; vertical-align: middle; border: none;">
                    <span style="font-size: 28px; color: #702e3d;">فاتورة</span>
                </td>
                <td style="text-align: left; vertical-align: middle; border: none;">
                    <img src="{{ public_path('images/logo.png') }}" alt="الشعار" style="max-height: 60px;">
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

        <div class="table-wrapper">
            {{-- <img src="{{ public_path('images/icon.png') }}" class="background-logo" alt="شعار خلفي"> --}}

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
                            <td>{{ $sb->booking_time }}</td>
                            <td>{{ optional($sb->staff)->name }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>



        <div class="total-container" dir="rtl">
            <span>الإجمالي</span> <span class="total-amount"> : {{ $booking->price }}</span>
            <img src="{{ public_path('images/Sa.png') }}" alt="العملة" class="currency-icon" style="width:20x;" />
        </div>

         <div class="qr" style="margin-bottom: 230px;">
            <div style="margin-bottom: 20px;">امسح رمز QR لمشاركة الحجز</div>
            <img style="width: 100px;height:100px" src="{{ $booking->qrCodeImage() }}" alt="رمز QR" />
        </div>

        <div class="footer"  style=" margin-top: 235px;">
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
