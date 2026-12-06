@extends('layouts.carehub')

@section('title', 'لوحة الصيدلية | CareHub')

@section('content')
<div class="page-title"><h1>لوحة الصيدلية</h1><p>متابعة طلبات الأدوية وتجهيزها وتحديث حالة التوصيل.</p></div><div class="sidebar-layout"><aside class="side"><b>الصيدلية</b><a href="pharmacy-dashboard.html">لوحة الصيدلية</a><a href="pharmacy-orders.html">لوحة الطلبات</a></aside><section><div class="stats-grid" id="pharmacyStats">
@foreach($stats as $s)
<div class="stat"><strong>{{ $s['value'] }}</strong><span>{{ $s['label'] }}</span></div>
@endforeach
</div><div class="panel"><h2>آخر الطلبات</h2><div id="pharmacyRecent">
@if($recent->isEmpty())
<p class="muted">لا توجد طلبات حتى الآن.</p>
@else
<div class="ch-table-scroll"><table class="table"><thead><tr><th>رقم الطلب</th><th>المريض</th><th>الحالة</th><th>التاريخ</th></tr></thead><tbody>
@foreach($recent as $o)
<tr><td>{{ $o->order_code }}</td><td>{{ $o->patient_name }}</td><td><span class="status">{{ $o->status }}</span></td><td>{{ ch_date($o->created_at, 'Y-m-d') }}</td></tr>
@endforeach
</tbody></table></div>
@endif
</div><a class="btn primary" href="pharmacy-orders.html">إدارة الطلبات</a></div></section></div><div class="notice" style="margin:12px 0">هذه الصفحة تعرض بيانات حقيقية من قاعدة البيانات للقراءة فقط. الإرسال والتعديل غير مفعّلين في هذه النسخة؛ المفعّل فعليًا: تسجيل الدخول وإنشاء الحساب واعتماد الحسابات من الإدارة.</div>
@endsection
