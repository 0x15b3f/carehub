@extends('layouts.carehub')

@section('title', 'إدارة نتائج التحاليل | CareHub')

@section('content')
<div class="page-title"><h1>إدارة نتائج التحاليل</h1><p>إدخال نتائج التحاليل وربطها بالحجز وملف المريض.</p></div><div class="sidebar-layout"><aside class="side"><div class="side-brand"><img src="{{ asset('assets/carehub-logo.png') }}?v=2" alt="CareHub" width="150" height="33"></div><b>المعمل الطبي</b><a href="lab-dashboard.html">لوحة المعمل</a><a href="lab-bookings.html">حجوزات التحاليل</a><a href="lab-results.html">النتائج</a></aside><section><div class="panel"><h2>إضافة نتيجة تحليل</h2><form data-readonly><div class="field"><label>رقم الحجز</label><select name="bookingId" id="labBookingSelect" required>
@forelse($bookings as $b)
<option value="{{ $b->booking_code }}">{{ $b->booking_code }} — {{ $b->patient_name }}</option>
@empty
<option value="">لا توجد حجوزات تم سحب عينتها</option>
@endforelse
</select></div><div class="field"><label>اسم التحليل</label><input name="testName" required></div><div class="field"><label>النتيجة / ملخص التقرير</label><textarea name="result" rows="4" required></textarea></div><div class="field"><label>تاريخ النتيجة</label><input type="date" name="resultDate" required></div><button class="btn primary">حفظ وإرسال النتيجة للمريض</button></form></div><div class="panel"><h2>النتائج المرسلة</h2><div id="labResultHistory">
@if($results->isEmpty())
<p class="muted">لم تُسجل نتائج بعد.</p>
@else
<div class="ch-table-scroll"><table class="table"><thead><tr><th>رقم النتيجة</th><th>التحليل</th><th>المريض</th><th>التاريخ</th></tr></thead><tbody>
@foreach($results as $r)
<tr><td>{{ $r->result_code }}</td><td>{{ $r->test_name }}</td><td>{{ $r->patient_name ?: '—' }}</td><td>{{ $r->result_date }}</td></tr>
@endforeach
</tbody></table></div>
@endif
</div></div></section></div><div class="notice" style="margin:12px 0">هذه الصفحة تعرض بيانات حقيقية من قاعدة البيانات للقراءة فقط. الإرسال والتعديل غير مفعّلين في هذه النسخة؛ المفعّل فعليًا: تسجيل الدخول وإنشاء الحساب واعتماد الحسابات من الإدارة.</div>
@endsection
