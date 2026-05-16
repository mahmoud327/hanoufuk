<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تأكيد الطلب</title>
</head>
<body>
<h2>مرحبًا {{ $customer }}</h2>
<p>تم تأكيد طلبك للمنتج التالي:</p>
<ul>
    <li><strong>المنتج:</strong> {{ $product }}</li>
    <li><strong>الكمية:</strong> {{ $quantity }}</li>
    <li><strong>معلومات العميل:</strong> {{ $customer }} - {{ $customerPhone }}</li>
</ul>
</body>
</html>
