@extends('layouts.carehub')

@section('title', 'لوحة مقدم الخدمة | CareHub')

@section('content')
<div class="page-title"><h1>لوحة مقدم الخدمة</h1><p>إدارة خدماتك ومتابعة طلبات العملاء.</p></div><div class="sidebar-layout"><aside class="side"><b>مقدم الخدمة</b><a href="provider-dashboard.html">لوحة التحكم</a><a href="provider-requests.html">الطلبات</a><a href="provider-profile.html">الملف الشخصي</a><a href="../index.html">تسجيل الخروج</a></aside><section><div class="stats" id="providerStats">
@foreach($stats as $s)
<div class="stat"><strong>{{ $s['value'] }}</strong><span>{{ $s['label'] }}</span></div>
@endforeach
</div><div class="panel"><h2>أهلاً بك في لوحة مقدم الخدمة</h2><p class="muted">تابع طلباتك وحدّث حالة الخدمات التي تقدمها.</p><a class="btn primary" href="provider-requests.html">عرض الطلبات</a></div></section></div>
@endsection
