@extends('layouts.carehub')

@section('title', 'لوحة المعمل الطبي | CareHub')

@section('content')
<div class="page-title"><h1>لوحة المعمل الطبي</h1><p>متابعة حجوزات التحاليل وإدخال النتائج وربطها بملفات المرضى.</p></div><div class="sidebar-layout"><aside class="side"><b>المعمل الطبي</b><a href="lab-dashboard.html">لوحة المعمل</a><a href="lab-bookings.html">حجوزات التحاليل</a><a href="lab-results.html">النتائج</a></aside><section><div class="stats-grid" id="labStats">
@foreach($stats as $s)
<div class="stat"><strong>{{ $s['value'] }}</strong><span>{{ $s['label'] }}</span></div>
@endforeach
</div><div class="panel"><h2>آخر الحجوزات</h2><div id="labRecent">
@if($recent->isEmpty())
<p class="muted">لا توجد حجوزات حتى الآن.</p>
@else
<div class="ch-table-scroll"><table class="table"><thead><tr><th>رقم الحجز</th><th>المريض</th><th>الموعد</th><th>الحالة</th></tr></thead><tbody>
@foreach($recent as $b)
<tr><td>{{ $b->booking_code }}</td><td>{{ $b->patient_name }}</td><td>{{ $b->appointment_date ?: '—' }}</td><td><span class="status">{{ $b->status }}</span></td></tr>
@endforeach
</tbody></table></div>
@endif
</div><a class="btn primary" href="lab-bookings.html">إدارة الحجوزات</a></div></section></div><div class="notice" style="margin:12px 0">هذه الصفحة تعرض بيانات حقيقية من قاعدة البيانات للقراءة فقط. الإرسال والتعديل غير مفعّلين في هذه النسخة؛ المفعّل فعليًا: تسجيل الدخول وإنشاء الحساب واعتماد الحسابات من الإدارة.</div>
@endsection
