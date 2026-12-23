@extends('layouts.carehub')

@section('title', 'ملف مقدم الخدمة | CareHub')

@section('content')
<div class="page-title"><h1>ملف مقدم الخدمة</h1><p>إدارة خدماتك ومتابعة طلبات العملاء.</p></div><div class="sidebar-layout"><aside class="side"><div class="side-brand"><img src="{{ asset('assets/carehub-logo.png') }}?v=2" alt="CareHub" width="150" height="33"></div><b>مقدم الخدمة</b><a href="provider-dashboard.html">لوحة التحكم</a><a href="provider-requests.html">الطلبات</a><a href="provider-profile.html">الملف الشخصي</a><a href="../index.html">تسجيل الخروج</a></aside><section><div class="panel"><form id="providerProfileForm" data-readonly><div id="providerProfileFields">
<div class="field"><label>الاسم بالكامل</label><input value="{{ $user->full_name }}" disabled></div>
<div class="field"><label>البريد الإلكتروني (معرف الدخول)</label><input value="{{ $user->email }}" disabled></div>
<div class="field"><label>رقم الهاتف</label><input value="{{ $user->phone }}" disabled></div>
<div class="two">
<div class="field"><label>المحافظة</label><input value="{{ $user->governorate }}" disabled></div>
<div class="field"><label>المنطقة</label><input value="{{ $user->area ?: 'غير محددة' }}" disabled></div>
</div>
<div class="two">
<div class="field"><label>الخدمة الأساسية</label><input value="{{ $profile->service_name ?? 'غير محددة' }}" disabled></div>
<div class="field"><label>التصنيف</label><input value="{{ $profile->service_category ?? '—' }}" disabled></div>
</div>
<div class="two">
<div class="field"><label>المؤهل الدراسي</label><input value="{{ $profile->qualification ?? '—' }}" disabled></div>
<div class="field"><label>سنوات الخبرة</label><input value="{{ $profile->experience_years ?? 0 }}" disabled></div>
</div>
<div class="two">
<div class="field"><label>السعر</label><input value="{{ $profile->price ?? '—' }}" disabled></div>
<div class="field"><label>وحدة التسعير</label><input value="{{ $profile->price_unit ?? '—' }}" disabled></div>
</div>
<div class="field"><label>نبذة مهنية</label><textarea rows="3" disabled>{{ $profile->bio ?? '' }}</textarea></div>
<div class="field"><label>حالة الاعتماد</label><input value="{{ $user->statusLabel() }}" disabled></div>
</div><button class="btn primary">حفظ التعديلات</button></form></div></section></div>
@endsection
