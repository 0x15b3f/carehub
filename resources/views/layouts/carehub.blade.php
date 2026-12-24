<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title', 'CareHub')</title>
<link rel="stylesheet" href="{{ asset('assets/style.css') }}">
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
CareHub · خدمات منزلية ورعاية موثوقة · جميع الحقوق محفوظة
</footer>
<form id="ch-logout-form" method="POST" action="{{ url('/logout') }}" hidden>@csrf</form>
@stack('scripts')
</body>
</html>
