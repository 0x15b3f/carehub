@extends('layouts.carehub')

@section('title', 'إدارة الطلبات | CareHub')

@section('content')
<div class="page-title"><h1>إدارة الطلبات</h1><p>إدارة ومتابعة منصة CareHub.</p></div><div class="sidebar-layout"><aside class="side"><b>الإدارة</b><a href="admin-dashboard.html">لوحة التحكم</a><a href="admin-users.html">المستخدمون</a><a href="admin-services.html">الخدمات</a><a href="admin-orders.html">الطلبات</a><a href="admin-complaints.html">الشكاوى والطوارئ</a><a href="../index.html">تسجيل الخروج</a></aside><section>
<div class="panel">
<form method="GET" action="{{ url('/pages/admin-orders') }}">
<div class="two">
<div class="field"><label>بحث</label><input name="q" value="{{ $filters['q'] }}" placeholder="رقم الطلب أو اسم العميل أو الهاتف"></div>
<div class="field"><label>نوع الطلب</label><select name="type">
<option value="">كل الأنواع</option>
@foreach(\App\Http\Controllers\AdminOrderController::TYPE_LABELS as $key => $label)
<option value="{{ $key }}" @selected($filters['type'] === $key)>{{ $label }}</option>
@endforeach
</select></div>
</div>
<div class="two">
<div class="field"><label>الحالة</label><input name="status" value="{{ $filters['status'] }}" placeholder="نص الحالة"></div>
<div class="field"><label>تصفية</label><button class="btn primary" type="submit">تطبيق</button> <a class="btn outline" href="{{ url('/pages/admin-orders') }}">مسح</a></div>
</div>
</form>
</div>
<div class="panel"><h2>كل الطلبات ({{ $orders->count() }})</h2><div class="ch-table-scroll"><table class="table"><thead><tr><th>النوع</th><th>رقم الطلب</th><th>الخدمة</th><th>العميل</th><th>الجهة</th><th>التاريخ</th><th>الحالة</th><th>إجراء</th></tr></thead><tbody id="adminRows">
@forelse($orders as $o)
<tr>
<td>{{ \App\Http\Controllers\AdminOrderController::TYPE_LABELS[$o['type']] }}</td>
<td>{{ $o['code'] }}</td>
<td>{{ $o['title'] ?: '—' }}</td>
<td>{{ $o['customer_name'] }}</td>
<td>{{ $o['provider_name'] ?: 'لم يُسند' }}</td>
<td>{{ ch_date($o['created_at'], 'Y-m-d') }}</td>
<td><span class="status">{{ $o['status'] }}</span></td>
<td>
<form method="POST" action="{{ url('/admin/orders/'.$o['type'].'/'.$o['id'].'/status') }}">
@csrf
@method('PATCH')
<select name="status">
@foreach(\App\Http\Controllers\AdminOrderController::TYPES[$o['type']]['statuses'] as $status)
<option value="{{ $status }}" @selected($o['status'] === $status)>{{ $status }}</option>
@endforeach
</select>
<button class="btn secondary" type="submit">تحديث الحالة</button>
</form>
</td>
</tr>
@empty
<tr><td colspan="8" class="muted">لا توجد طلبات مطابقة</td></tr>
@endforelse
</tbody></table></div></div>
</section></div>
@endsection
