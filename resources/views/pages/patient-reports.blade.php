@extends('layouts.carehub')

@section('title', 'تقارير ونتائج التحاليل | CareHub')

@section('content')
<div class="page-title"><h1>تقارير ونتائج التحاليل</h1><p>كل نتيجة معملية مرتبطة بحجز المريض وتظهر هنا بعد اعتماد المعمل وإرسالها.</p></div><div class="sidebar-layout"><aside class="side"><div class="side-brand"><img src="{{ asset('assets/carehub-logo.png') }}?v=2" alt="CareHub" width="150" height="33"></div><b>العميل</b><a href="customer-dashboard.html">لوحة التحكم</a><a href="services.html">استعراض الخدمات</a><a href="providers.html">مقدمو الخدمات</a><a href="customer-orders.html">طلباتي</a><a href="lab-booking.html">حجز تحليل</a><a href="patient-reports.html">نتائج التحاليل</a><a href="customer-pharmacy-orders.html">طلب دواء</a><a href="favorites.html">المفضلة</a><a href="complaints.html">الشكاوى</a></aside><section><div class="panel"><h2>نتائج التحاليل الخاصة بي</h2><div id="patientReports">
@if($results->isEmpty())
<p class="muted">لا توجد نتائج تحاليل مرتبطة بحسابك حتى الآن.</p>
@else
@foreach($results as $r)
<div class="panel" style="margin-bottom:14px">
<div class="price-row"><h3 style="margin:0">{{ $r->test_name }}</h3><span class="status">{{ $r->result_date }}</span></div>
<p class="muted">المعمل: {{ $r->lab_name ?: '—' }} · رقم الحجز: {{ $r->booking_code }}</p>
<p>{{ $r->result_text }}</p>
</div>
@endforeach
@endif
</div></div></section></div><div class="notice" style="margin:12px 0">هذه الصفحة تعرض بيانات حقيقية من قاعدة البيانات للقراءة فقط. الإرسال والتعديل غير مفعّلين في هذه النسخة؛ المفعّل فعليًا: تسجيل الدخول وإنشاء الحساب واعتماد الحسابات من الإدارة.</div>
@endsection
