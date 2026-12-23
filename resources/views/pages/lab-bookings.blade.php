@extends('layouts.carehub')

@section('title', 'حجوزات التحاليل | CareHub')

@section('content')
<div class="page-title"><h1>حجوزات التحاليل</h1><p>استقبال الطلبات وتأكيد الموعد أو رفضه وتحديث حالة السحب.</p></div><div class="sidebar-layout"><aside class="side"><div class="side-brand"><img src="{{ asset('assets/carehub-logo.png') }}?v=2" alt="CareHub" width="150" height="33"></div><b>المعمل الطبي</b><a href="lab-dashboard.html">لوحة المعمل</a><a href="lab-bookings.html">حجوزات التحاليل</a><a href="lab-results.html">النتائج</a></aside><section><div class="panel"><h2>طلبات حجز التحاليل</h2><div id="labBookings">
@if($bookings->isEmpty())
<p class="muted">لا توجد حجوزات مسندة إلى معملك حتى الآن.</p>
@else
<div class="ch-table-scroll"><table class="table"><thead><tr><th>رقم الحجز</th><th>المريض</th><th>الهاتف</th><th>التحاليل</th><th>الموعد</th><th>الحالة</th></tr></thead><tbody>
@foreach($bookings as $b)
<tr>
<td>{{ $b->booking_code }}</td>
<td>{{ $b->patient_name }}</td>
<td>{{ $b->phone }}</td>
<td>{{ $b->service_type ?: '—' }}</td>
<td>{{ $b->appointment_date ?: '—' }}</td>
<td><span class="status">{{ $b->status }}</span></td>
</tr>
@endforeach
</tbody></table></div>
@endif
</div></div></section></div><div class="notice" style="margin:12px 0">هذه الصفحة تعرض بيانات حقيقية من قاعدة البيانات للقراءة فقط. الإرسال والتعديل غير مفعّلين في هذه النسخة؛ المفعّل فعليًا: تسجيل الدخول وإنشاء الحساب واعتماد الحسابات من الإدارة.</div>
@endsection
