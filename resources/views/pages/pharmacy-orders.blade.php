@extends('layouts.carehub')

@section('title', 'طلبات الأدوية الواردة | CareHub')

@section('content')
<div class="page-title"><h1>طلبات الأدوية الواردة</h1><p>مراجعة طلبات العملاء وتأكيد التوفر والتجهيز والتوصيل.</p></div><div class="sidebar-layout"><aside class="side"><div class="side-brand"><img src="{{ asset('assets/carehub-logo.png') }}?v=2" alt="CareHub" width="150" height="33"></div><b>الصيدلية</b><a href="pharmacy-dashboard.html">لوحة الصيدلية</a><a href="pharmacy-orders.html">لوحة الطلبات</a></aside><section><div class="panel"><h2>الطلبات الواردة</h2><div id="pharmacyOrders">
@if($orders->isEmpty())
<p class="muted">لا توجد طلبات مسندة إلى صيدليتك حتى الآن.</p>
@else
<div class="ch-table-scroll"><table class="table"><thead><tr><th>رقم الطلب</th><th>المريض</th><th>الهاتف</th><th>العنوان</th><th>الحالة</th><th>الإجمالي</th></tr></thead><tbody>
@foreach($orders as $o)
<tr>
<td>{{ $o->order_code }}</td>
<td>{{ $o->patient_name }}</td>
<td>{{ $o->phone }}</td>
<td>{{ $o->address }}</td>
<td><span class="status">{{ $o->status }}</span></td>
<td>{{ $o->total_amount ? $o->total_amount.' ج.م' : '—' }}</td>
</tr>
@endforeach
</tbody></table></div>
@endif
</div></div></section></div><div class="notice" style="margin:12px 0">هذه الصفحة تعرض بيانات حقيقية من قاعدة البيانات للقراءة فقط. الإرسال والتعديل غير مفعّلين في هذه النسخة؛ المفعّل فعليًا: تسجيل الدخول وإنشاء الحساب واعتماد الحسابات من الإدارة.</div>
@endsection
