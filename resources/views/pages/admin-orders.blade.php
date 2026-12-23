@extends('layouts.carehub')

@section('title', 'إدارة الطلبات | CareHub')

@section('content')
<div class="page-title"><h1>إدارة الطلبات</h1><p>إدارة ومتابعة منصة CareHub.</p></div><div class="sidebar-layout"><aside class="side"><div class="side-brand"><img src="{{ asset('assets/carehub-logo.png') }}?v=2" alt="CareHub" width="150" height="33"></div><b>الإدارة</b><a href="admin-dashboard.html">لوحة التحكم</a><a href="admin-users.html">المستخدمون</a><a href="admin-services.html">الخدمات</a><a href="admin-orders.html">الطلبات</a><a href="admin-complaints.html">الشكاوى والطوارئ</a><a href="../index.html">تسجيل الخروج</a></aside><section>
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
<div class="panel"><h2>كل الطلبات ({{ $orders->count() }})</h2><div class="ch-table-scroll"><table class="table booking-order-table"><thead><tr><th>النوع</th><th>رقم الطلب</th><th>الخدمة</th><th>العميل</th><th>الجهة</th><th>التاريخ</th><th>الحالة</th><th>الدفع والصور</th><th>إجراء</th></tr></thead><tbody id="adminRows">
@forelse($orders as $o)
<tr>
<td>{{ \App\Http\Controllers\AdminOrderController::TYPE_LABELS[$o['type']] }}</td>
<td><bdi class="booking-order-code">{{ $o['code'] }}</bdi></td>
<td>{{ $o['title'] ?: '—' }}</td>
<td>{{ $o['customer_name'] }}</td>
<td>{{ $o['provider_name'] ?: 'لم يُسند' }}</td>
<td>{{ ch_date($o['created_at'], 'Y-m-d') }}</td>
<td><span class="status">{{ $o['status'] }}</span></td>
<td>
@if($o['type'] === 'service')
<button class="btn outline booking-details-toggle" type="button" aria-expanded="false" aria-controls="booking-detail-{{ $o['id'] }}">تفاصيل الطلب</button>
@else
<span class="muted">—</span>
@endif
</td>
<td>
<form method="POST" action="{{ url('/admin/orders/'.$o['type'].'/'.$o['id'].'/status') }}">
@csrf
@method('PATCH')
<select name="status" aria-label="حالة الطلب {{ $o['code'] }}">
@foreach(\App\Http\Controllers\AdminOrderController::TYPES[$o['type']]['statuses'] as $status)
<option value="{{ $status }}" @selected($o['status'] === $status)>{{ $status }}</option>
@endforeach
</select>
<button class="btn secondary" type="submit">تحديث الحالة</button>
</form>
</td>
</tr>
@if($o['type'] === 'service')
<tr class="booking-detail-row" id="booking-detail-{{ $o['id'] }}" hidden>
<td colspan="9"><section class="booking-admin-details">
<h3>تفاصيل الطلب <bdi>{{ $o['code'] }}</bdi></h3>
<dl class="booking-admin-meta"><div><dt>سعر الخدمة</dt><dd> {{ $o['price'] === null ? 'غير محدد' : $o['price'] . ' ج.م' }}</dd></div>
<div><dt>اختيار الدفع</dt><dd> @if($o['payment_type']){{ $o['payment_type'] === 'deposit' ? 'مقدم ' . $o['deposit_amount'] . ' ج.م' : 'المبلغ كامل' }} — {{ $o['payment_timing'] === 'now' ? 'دفع فوري مطلوب' : 'دفع لاحق مطلوب' }} @else غير مسجل @endif</dd></div>
<div><dt>وصف العيب</dt><dd>{{ $o['defect_description'] ?: 'غير مسجل' }}</dd></div>
<div><dt>مقاس العيب</dt><dd>{{ $o['defect_size'] ?: 'غير مسجل' }}</dd></div></dl>
<div class="booking-admin-gallery" aria-label="صور الإثبات">
@forelse($o['photos'] as $photo)
<a href="{{ route('admin.booking-photos.show', $photo) }}" target="_blank" rel="noopener"><img src="{{ route('admin.booking-photos.show', $photo) }}" alt="صورة إثبات {{ $loop->iteration }}"></a>
@empty<small class="muted">لا توجد صور إثبات لهذا الطلب.</small>
@endforelse
</div>
</section></td></tr>
@endif
@empty
<tr><td colspan="9" class="muted">لا توجد طلبات مطابقة</td></tr>
@endforelse
</tbody></table></div></div>
</section></div>
<script>
document.querySelectorAll('.booking-details-toggle').forEach(button => {
    button.addEventListener('click', () => {
        const row = document.getElementById(button.getAttribute('aria-controls'));
        row.hidden = !row.hidden;
        button.setAttribute('aria-expanded', String(!row.hidden));
    });
});
</script>
@endsection
