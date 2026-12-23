@extends('layouts.carehub')

@section('title', 'التقارير ومراقبة الجودة | CareHub')

@section('content')
<div class="page-title"><h1>التقارير ومراقبة الجودة</h1><p>متابعة مؤشرات الحجوزات ونتائج المعامل وطلبات الأدوية والتقييمات.</p></div><div class="sidebar-layout"><aside class="side"><div class="side-brand"><img src="{{ asset('assets/carehub-logo.png') }}?v=2" alt="CareHub" width="150" height="33"></div><b>إدارة المنصة</b><a href="admin-dashboard.html">لوحة التحكم</a><a href="admin-users.html">المستخدمون</a><a href="admin-services.html">الخدمات</a><a href="admin-orders.html">الطلبات</a><a href="admin-complaints.html">الشكاوى والطوارئ</a><a href="admin-reports.html">التقارير والجودة</a></aside><section><div class="stats-grid" id="qualityStats">
@foreach($stats as $s)
<div class="stat"><strong>{{ $s['value'] }}</strong><span>{{ $s['label'] }}</span></div>
@endforeach
</div><div class="panel"><h2>ملخص نشاط المنصة</h2><div id="qualitySummary">
<div class="ch-table-scroll"><table class="table"><thead><tr><th>المؤشر</th><th>القيمة</th></tr></thead><tbody>
@foreach($summary as $row)
<tr><td>{{ $row['label'] }}</td><td>{{ $row['value'] }}</td></tr>
@endforeach
</tbody></table></div>
</div></div><div class="panel"><h2>آخر تقييمات الخدمات</h2><div id="qualityReviews">
@if($reviews->isEmpty())
<p class="muted">لا توجد تقييمات مسجلة بعد.</p>
@else
<div class="ch-table-scroll"><table class="table"><thead><tr><th>مقدم الخدمة</th><th>التقييم</th><th>التعليق</th><th>التاريخ</th></tr></thead><tbody>
@foreach($reviews as $r)
<tr><td>{{ $r->provider_name ?: '—' }}</td><td>{{ $r->rating }} / 5</td><td>{{ $r->comment ?: '—' }}</td><td>{{ ch_date($r->created_at, 'Y-m-d') }}</td></tr>
@endforeach
</tbody></table></div>
@endif
</div></div></section></div><div class="notice" style="margin:12px 0">هذه الصفحة تعرض بيانات حقيقية من قاعدة البيانات للقراءة فقط. الإرسال والتعديل غير مفعّلين في هذه النسخة؛ المفعّل فعليًا: تسجيل الدخول وإنشاء الحساب واعتماد الحسابات من الإدارة.</div>
@endsection
