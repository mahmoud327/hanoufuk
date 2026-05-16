<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Open {{ $payload['slug'] }}</title>

    <!-- 🟢 Smart App Banner (iOS) -->
    <meta name="apple-itunes-app"
        content="app-id=6739979746, app-argument=glowing://salon/{{ urlencode($payload['slug']) }}">

    <!-- 🔗 Canonical -->
    <link rel="canonical" href="https://aman.glowing.app/salon/{{ urlencode($payload['slug']) }}">

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fafafa;
            color: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            flex-direction: column;
            text-align: center;
            margin: 0;
        }

        .logo {
            margin-bottom: 25px;
        }

        .loader {
            border: 6px solid #f3f3f3;
            border-top: 6px solid #443A49;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin-bottom: 20px;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .text {
            font-size: 1.1rem;
        }

        .store-buttons {
            margin-top: 25px;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .store-buttons a img {
            height: 60px;
            width: auto;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 10px;
        }

        .store-buttons a img:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        @media (max-width: 480px) {
            .store-buttons a img {
                height: 50px;
            }
        }
    </style>
</head>

<body>

    <a href="#" class="logo">
        <img src="{{ asset('assets/images/logo.png') }}" alt="Glowing Logo" height="125"
            class="auth-logo logo-dark mx-auto">
    </a>

    <div class="loader"></div>
    <div class="text">
        Opening <strong>{{ $payload['slug'] }}</strong>…
    </div>

    <script>
        (function() {
            var salonSlug = "{{ $payload['slug'] }}";
            var androidPackage = "com.app.Glowing";
            var iosAppStore = "https://apps.apple.com/sa/app/%EF%BD%87lowing/id6739979746";
            var androidStore = "https://play.google.com/store/apps/details?id=" + androidPackage + "&pli=1";

            var intentUrl = "intent://salon/" + encodeURIComponent(salonSlug) +
                "#Intent;scheme=glowing;package=" + androidPackage +
                ";S.browser_fallback_url=" + encodeURIComponent(androidStore) + ";end";

            var customScheme = "glowing://salon/" + encodeURIComponent(salonSlug);

            var ua = navigator.userAgent || navigator.vendor || window.opera;
            var isAndroid = /android/i.test(ua);
            var isIOS = /iPad|iPhone|iPod/.test(ua) && !window.MSStream;

            if (isAndroid) {
                window.location = intentUrl;
                return;
            }

            if (isIOS) {
                var now = Date.now();
                var iframe = document.createElement('iframe');
                iframe.style.display = 'none';
                iframe.src = customScheme;
                document.body.appendChild(iframe);

                setTimeout(function() {
                    if (Date.now() - now < 2000) {
                        window.location = iosAppStore;
                    }
                }, 800);

                return;
            }

            // 🟡 الحالة الخاصة بالكمبيوتر (PC / Laptop)
            document.body.innerHTML = `
                <div style="text-align:center; font-family: Arial; padding: 20px;">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="Glowing Logo" height="120" style="margin-bottom:20px;">
                    <h2>افتح التطبيق على هاتفك</h2>
                    <p>يمكنك تنزيل تطبيق Glowing من أحد المتاجر التالية:</p>
                    <div class="store-buttons">
                        <a href="${androidStore}" target="_blank">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg"
                                 alt="Get it on Google Play" style="width:145px;">
                        </a>
                        <a href="${iosAppStore}" target="_blank">
                            <img src="https://developer.apple.com/assets/elements/badges/download-on-the-app-store.svg"
                                 alt="Download on the App Store" style="width:145px;">
                        </a>
                    </div>
                </div>
            `;
        })();
    </script>

</body>

</html>
