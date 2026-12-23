<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title', 'CareHub')</title>
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32.png') }}">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
<link rel="stylesheet" href="{{ asset('assets/style.css') }}?v=8">
<script defer src="{{ asset('assets/carehub-ui.js') }}"></script>
@stack('head')
</head>
<body>
@include('partials.header')
<main class="container">
@if(session('status'))
<div class="notice" style="margin:14px 0">{{ session('status') }}</div>
@endif
@if(session('error'))
<div class="notice" style="margin:14px 0;background:#fdecee;color:#a81727;border-color:#f7cfd4">{{ session('error') }}</div>
@endif
@yield('content')
</main>
<footer class="footer">
<img class="footer-logo" src="{{ asset('assets/carehub-logo.png') }}?v=2" alt="CareHub" width="160" height="35">
<div>CareHub · خدمات منزلية ورعاية موثوقة · جميع الحقوق محفوظة</div>
</footer>
<form id="ch-logout-form" method="POST" action="{{ url('/logout') }}" hidden>@csrf</form>
@stack('scripts')
</body>
</html>
