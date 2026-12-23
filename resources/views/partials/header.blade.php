@php
    $roleLabels = [
        'admin' => 'إدارة المنصة',
        'provider' => 'مقدم الخدمة',
        'lab' => 'المعمل الطبي',
        'pharmacy' => 'الصيدلية',
        'customer' => 'العميل',
    ];
@endphp
<header class="top">
<nav class="nav">
<a class="brand" href="{{ url('/') }}"><img class="brand-logo" src="{{ asset('assets/carehub-logo.png') }}?v=2" alt="CareHub" width="220" height="48"></a>
<div class="links">
@foreach($nav as $link)
<a class="{{ $link['class'] }}" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
@endforeach
</div>
<div class="nav-actions">
@auth
<span><b>{{ auth()->user()->full_name }}</b><small style="display:block">{{ $roleLabels[auth()->user()->role] ?? 'العميل' }}</small></span>
<button class="btn outline" type="button" onclick="chLogout()">خروج</button>
@else
<a class="btn outline" href="{{ url('/login?role=customer') }}">تسجيل الدخول</a>
<a class="btn primary" href="{{ url('/register') }}">إنشاء حساب</a>
@endauth
</div>
</nav>
</header>
