@extends('layouts.carehub')

@section('title', 'لوحة الصيدلية | CareHub')

@section('content')
<div class="page-title"><h1>لوحة الصيدلية</h1><p>متابعة طلبات الأدوية وتجهيزها وتحديث حالة التوصيل.</p></div><div class="sidebar-layout"><aside class="side"><div class="side-brand"><img src="{{ asset('assets/carehub-logo.png') }}?v=2" alt="CareHub" width="150" height="33"></div><b>الصيدلية</b><a class="active" href="pharmacy-dashboard.html">لوحة الصيدلية</a><a href="pharmacy-orders.html">لوحة الطلبات</a></aside><section>
@if($errors->any())<div class="notice" style="margin:0 0 12px;background:#fdecee;color:#a81727">{{ $errors->first() }}</div>@endif
<div class="stats-grid" id="pharmacyStats">
@foreach($stats as $s)
<div class="stat"><strong>{{ $s['value'] }}</strong><span>{{ $s['label'] }}</span></div>
@endforeach
</div>
<div class="panel"><h2>طلبات تحتاج إجراء ({{ $pending->count() }})</h2>
@if($pending->isEmpty())
<p class="muted">لا توجد طلبات بانتظار إجراء الآن.</p>
@else
<div class="ch-table-scroll"><table class="table"><thead><tr><th>رقم الطلب</th><th>المريض</th><th>الهاتف</th><th>الحالة</th><th>الإجمالي</th><th>إجراء</th></tr></thead><tbody>
@foreach($pending as $o)
<tr>
<td>{{ $o->order_code }}</td>
<td>{{ $o->patient_name }}</td>
<td>{{ $o->phone }}</td>
<td><span class="status">{{ $o->status }}</span></td>
<td>{{ $o->total_amount ? $o->total_amount.' ج.م' : '—' }}</td>
<td>
@if($o->status === 'طلب جديد - بانتظار مراجعة الصيدلية')
<form method="POST" action="{{ url('/pharmacy/orders/'.$o->id.'/status') }}" style="display:inline">
@csrf
@method('PATCH')
<input type="hidden" name="status" value="قيد التجهيز">
<button class="btn secondary" type="submit">قبول الطلب</button>
</form>
<form method="POST" action="{{ url('/pharmacy/orders/'.$o->id.'/status') }}" style="display:inline">
@csrf
@method('PATCH')
<input type="hidden" name="status" value="مرفوض">
<button class="btn outline" type="submit">رفض</button>
</form>
@else
<details>
<summary class="btn outline">تحديد القيمة</summary>
<form method="POST" action="{{ url('/pharmacy/orders/'.$o->id.'/total') }}">
@csrf
@method('PATCH')
<div class="field"><label>إجمالي الطلب (ج.م)</label><input type="number" step="0.01" min="0" name="total_amount" value="{{ $o->total_amount }}" required></div>
<div class="field"><label>رسوم التوصيل (ج.م)</label><input type="number" step="0.01" min="0" name="delivery_fee" value="{{ $o->delivery_fee }}"></div>
<button class="btn primary" type="submit">حفظ القيمة</button>
</form>
</details>
<form method="POST" action="{{ url('/pharmacy/orders/'.$o->id.'/status') }}" style="display:inline">
@csrf
@method('PATCH')
<input type="hidden" name="status" value="تم التسليم">
<button class="btn secondary" type="submit">تم التسليم</button>
</form>
@endif
</td>
</tr>
@endforeach
</tbody></table></div>
@endif
</div>
<div class="panel"><h2>آخر الطلبات</h2><div id="pharmacyRecent">
@if($recent->isEmpty())
<p class="muted">لا توجد طلبات حتى الآن.</p>
@else
<div class="ch-table-scroll"><table class="table"><thead><tr><th>رقم الطلب</th><th>المريض</th><th>الحالة</th><th>التاريخ</th></tr></thead><tbody>
@foreach($recent as $o)
<tr><td>{{ $o->order_code }}</td><td>{{ $o->patient_name }}</td><td><span class="status">{{ $o->status }}</span></td><td>{{ ch_date($o->created_at, 'Y-m-d') }}</td></tr>
@endforeach
</tbody></table></div>
@endif
</div><a class="btn primary" href="pharmacy-orders.html">إدارة الطلبات</a></div>
</section></div>
@endsection
