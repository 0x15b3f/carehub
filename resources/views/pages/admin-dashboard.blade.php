@extends('layouts.carehub')

@section('title', 'لوحة الإدارة | CareHub')

@section('content')
<div class="page-title"><h1>لوحة الإدارة</h1><p>إدارة ومتابعة منصة CareHub.</p></div><div class="sidebar-layout"><aside class="side"><div class="side-brand"><img src="{{ asset('assets/carehub-logo.png') }}?v=2" alt="CareHub" width="150" height="33"></div><b>الإدارة</b><a href="admin-dashboard.html">لوحة التحكم</a><a href="admin-users.html">المستخدمون</a><a href="admin-services.html">الخدمات</a><a href="admin-orders.html">الطلبات</a><a href="admin-complaints.html">الشكاوى والطوارئ</a><a href="../index.html">تسجيل الخروج</a></aside><section><div class="stats" id="adminStats">
@foreach($stats as $s)
<div class="stat"><strong>{{ $s['value'] }}</strong><span>{{ $s['label'] }}</span></div>
@endforeach
</div><div class="panel"><h2>نظرة عامة على CareHub</h2><p class="muted">تابع نشاط المنصة وأدر الحسابات والخدمات والطلبات من مكان واحد.</p><div class="actions"><a class="btn primary" href="admin-users.html">إدارة المستخدمين</a><a class="btn secondary" href="admin-services.html">إدارة الخدمات</a><a class="btn outline" href="admin-orders.html">متابعة الطلبات</a></div></div></section></div>
@endsection
