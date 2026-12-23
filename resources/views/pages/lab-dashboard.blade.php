@extends('layouts.carehub')

@section('title', 'لوحة المعمل الطبي | CareHub')

@section('content')
<div class="page-title"><h1>لوحة المعمل الطبي</h1><p>متابعة حجوزات التحاليل وإدخال النتائج وربطها بملفات المرضى.</p></div><div class="sidebar-layout"><aside class="side"><div class="side-brand"><img src="{{ asset('assets/carehub-logo.png') }}?v=2" alt="CareHub" width="150" height="33"></div><b>المعمل الطبي</b><a class="active" href="lab-dashboard.html">لوحة المعمل</a><a href="lab-bookings.html">حجوزات التحاليل</a><a href="lab-results.html">النتائج</a></aside><section>
@if($errors->any())<div class="notice" style="margin:0 0 12px;background:#fdecee;color:#a81727">{{ $errors->first() }}</div>@endif
<div class="stats-grid" id="labStats">
@foreach($stats as $s)
<div class="stat"><strong>{{ $s['value'] }}</strong><span>{{ $s['label'] }}</span></div>
@endforeach
</div>
<div class="panel"><h2>حجوزات تحتاج إجراء ({{ $pending->count() }})</h2>
@if($pending->isEmpty())
<p class="muted">لا توجد حجوزات بانتظار إجراء الآن.</p>
@else
<div class="ch-table-scroll"><table class="table"><thead><tr><th>رقم الحجز</th><th>المريض</th><th>الهاتف</th><th>الموعد</th><th>الحالة</th><th>إجراء</th></tr></thead><tbody>
@foreach($pending as $b)
<tr>
<td>{{ $b->booking_code }}</td>
<td>{{ $b->patient_name }}</td>
<td>{{ $b->phone }}</td>
<td>{{ $b->appointment_date ?: '—' }}</td>
<td><span class="status">{{ $b->status }}</span></td>
<td>
@if($b->status === 'بانتظار تأكيد المعمل')
<form method="POST" action="{{ url('/lab/bookings/'.$b->id.'/status') }}" style="display:inline">
@csrf
@method('PATCH')
<input type="hidden" name="status" value="تم تأكيد الحجز">
<button class="btn secondary" type="submit">تأكيد الحجز</button>
</form>
<form method="POST" action="{{ url('/lab/bookings/'.$b->id.'/status') }}" style="display:inline">
@csrf
@method('PATCH')
<input type="hidden" name="status" value="مرفوض">
<button class="btn outline" type="submit">رفض</button>
</form>
@elseif($b->status === 'تم تأكيد الحجز')
<form method="POST" action="{{ url('/lab/bookings/'.$b->id.'/status') }}" style="display:inline">
@csrf
@method('PATCH')
<input type="hidden" name="status" value="تم سحب العينة">
<button class="btn secondary" type="submit">تم سحب العينة</button>
</form>
@else
<details>
<summary class="btn primary">إصدار النتيجة</summary>
<form method="POST" action="{{ url('/lab/bookings/'.$b->id.'/result') }}">
@csrf
<div class="field"><label>اسم التحليل</label><input name="test_name" required maxlength="180" value="{{ $b->service_type }}"></div>
<div class="field"><label>نص النتيجة</label><textarea name="result_text" rows="3" required maxlength="5000"></textarea></div>
<div class="field"><label>تاريخ النتيجة</label><input type="date" name="result_date" value="{{ now()->toDateString() }}" required></div>
<button class="btn primary" type="submit">حفظ النتيجة وإغلاق الحجز</button>
</form>
</details>
@endif
</td>
</tr>
@endforeach
</tbody></table></div>
@endif
</div>
<div class="panel"><h2>آخر الحجوزات</h2><div id="labRecent">
@if($recent->isEmpty())
<p class="muted">لا توجد حجوزات حتى الآن.</p>
@else
<div class="ch-table-scroll"><table class="table"><thead><tr><th>رقم الحجز</th><th>المريض</th><th>الموعد</th><th>الحالة</th></tr></thead><tbody>
@foreach($recent as $b)
<tr><td>{{ $b->booking_code }}</td><td>{{ $b->patient_name }}</td><td>{{ $b->appointment_date ?: '—' }}</td><td><span class="status">{{ $b->status }}</span></td></tr>
@endforeach
</tbody></table></div>
@endif
</div><a class="btn primary" href="lab-bookings.html">إدارة الحجوزات</a></div>
</section></div>
@endsection
