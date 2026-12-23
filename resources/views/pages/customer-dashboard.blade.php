@extends('layouts.carehub')

@section('title', 'لوحة العميل | CareHub')

@section('content')
<div class="page-title"><h1>لوحة العميل</h1><p>ملخص حسابك وخدماتك</p></div><div class="sidebar-layout"><aside class="side"><div class="side-brand"><img src="{{ asset('assets/carehub-logo.png') }}?v=2" alt="CareHub" width="150" height="33"></div><b>حساب العميل</b><a class="active" href="customer-dashboard.html">لوحة التحكم</a><a href="customer-orders.html">طلباتي</a><a href="customer-profile.html">الملف الشخصي</a><a href="services.html">استعراض الخدمات</a><a href="providers.html">مقدمو الخدمات</a><a href="favorites.html">المفضلة</a><a href="notifications.html">الإشعارات</a><a href="complaints.html">الشكاوى والدعم</a><a href="../index.html" onclick="chLogout()">تسجيل الخروج</a></aside><section><div class="stats" id="customerStats">
@foreach($stats as $s)
<div class="stat"><strong>{{ $s['value'] }}</strong><span>{{ $s['label'] }}</span></div>
@endforeach
</div><div class="section-head"><h2>خدمات مقترحة لك</h2><a class="btn outline" href="services.html">تصفح الخدمات</a></div><div class="grid"><a class="card" href="service-details.html?service=0"><div class="service-icon">♧</div><h3>رعاية كبار السن</h3><p>رعاية ومرافقة يومية داخل المنزل</p><b class="price">350 ج.م</b></a><a class="card" href="service-details.html?service=1"><div class="service-icon">♥</div><h3>مرافق منزلي</h3><p>مساعدة في الأنشطة اليومية والرعاية الشخصية</p><b class="price">300 ج.م</b></a><a class="card" href="service-details.html?service=2"><div class="service-icon">⌂</div><h3>تنظيف المنازل</h3><p>خدمات نظافة منزلية بمواعيد مرنة</p><b class="price">280 ج.م</b></a></div></section></div>
@endsection
