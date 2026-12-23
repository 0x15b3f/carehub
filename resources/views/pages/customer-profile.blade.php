@extends('layouts.carehub')

@section('title', 'الملف الشخصي | CareHub')

@section('content')
<div class="page-title"><h1>الملف الشخصي</h1><p>إدارة بياناتك الشخصية</p></div><div class="sidebar-layout"><aside class="side"><div class="side-brand"><img src="{{ asset('assets/carehub-logo.png') }}?v=2" alt="CareHub" width="150" height="33"></div><b>حساب العميل</b><a class="active" href="customer-dashboard.html">لوحة التحكم</a><a href="customer-orders.html">طلباتي</a><a href="customer-profile.html">الملف الشخصي</a><a href="services.html">استعراض الخدمات</a><a href="providers.html">مقدمو الخدمات</a><a href="favorites.html">المفضلة</a><a href="notifications.html">الإشعارات</a><a href="complaints.html">الشكاوى والدعم</a><a href="../index.html" onclick="chLogout()">تسجيل الخروج</a></aside><section><div class="panel"><form id="customerProfileForm" data-readonly><div id="customerProfileFields">
<div class="field"><label>الاسم بالكامل</label><input value="{{ $user->full_name }}" disabled></div>
<div class="field"><label>البريد الإلكتروني (معرف الدخول)</label><input value="{{ $user->email }}" disabled></div>
<div class="field"><label>رقم الهاتف</label><input value="{{ $user->phone }}" disabled></div>
<div class="two">
<div class="field"><label>المحافظة</label><input value="{{ $user->governorate }}" disabled></div>
<div class="field"><label>المنطقة</label><input value="{{ $user->area ?: 'غير محددة' }}" disabled></div>
</div>
<div class="field"><label>العنوان</label><textarea disabled rows="2">{{ $user->address ?: 'غير محدد' }}</textarea></div>
<div class="field"><label>تاريخ إنشاء الحساب</label><input value="{{ ch_date($user->created_at, 'Y-m-d') }}" disabled></div>
</div><button class="btn primary">حفظ التعديلات</button></form></div></section></div>
@endsection
