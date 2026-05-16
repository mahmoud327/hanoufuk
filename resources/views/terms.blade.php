<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('terms.title') }}</title>
    <style>
        /* Style customization */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            direction: rtl; /* Default to Arabic */
        }

        nav {
            background-color: #0bb197;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        nav .logo {
            font-size: 24px;
            font-weight: bold;
        }

        nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
        }

        nav ul li {
            margin-left: 20px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-size: 16px;
        }

        .container {
            width: 90%;
            max-width: 800px;
            margin: 50px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        h1 {
            font-size: 24px;
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }

        .footer {
            text-align: center;
            font-size: 14px;
            color: #888;
            background-color: #333;
            color: white;
            padding: 10px 0;
            position: fixed;
            width: 100%;
            bottom: 0;
        }

        .footer a {
            color: #0bb197;
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        /* Dropdown styling */
        select {
            font-size: 16px;
            padding: 5px 10px;
            background-color: #0bb197;
            color: white;
            border: none;
            border-radius: 5px;
            margin-left: 20px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav>
    <div class="logo">
        <img src="{{ asset('assets/images/logo.png') }}" alt="logo-sm-light" height="50">
    </div>
    {{-- <ul>
        <li><a href="{{ url('/') }}">{{ __('lang.home') }}</a></li>
        <li><a href="{{ url('/services') }}">{{ __('lang.services') }}</a></li>
    </ul> --}}
    <!-- Language Switcher Dropdown -->
    <select onchange="window.location.href = this.value;">
        <option value="{{ LaravelLocalization::getLocalizedURL('ar', null, [], true) }}" {{ app()->getLocale() == 'ar' ? 'selected' : '' }}>العربية</option>
        <option value="{{ LaravelLocalization::getLocalizedURL('en', null, [], true) }}" {{ app()->getLocale() == 'en' ? 'selected' : '' }}>English</option>
    </select>
</nav>

<!-- Main Content -->
<div class="container">
    <h1>{{ __('lang.terms') }}</h1>
    <div class="lang-content">
        {!!  html_entity_decode($term->description) !!}
    </div>
</div>

<!-- Footer -->
{{-- <div class="footer">
    <p>{{ __('lang.content') }}</p>
</div> --}}

<!-- Script for handling language switching -->
<script>
    // When language is selected from dropdown, page reloads with the selected language
</script>

</body>
</html>
