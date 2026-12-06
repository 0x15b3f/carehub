@extends('layouts.carehub')

@section('title', 'إدارة الطلبات | CareHub')

@section('content')
<div class="page-title"><h1>إدارة الطلبات</h1><p>إدارة ومتابعة منصة CareHub.</p></div><div class="sidebar-layout"><aside class="side"><b>الإدارة</b><a href="admin-dashboard.html">لوحة التحكم</a><a href="admin-users.html">المستخدمون</a><a href="admin-services.html">الخدمات</a><a href="admin-orders.html">الطلبات</a><a href="admin-complaints.html">الشكاوى والطوارئ</a><a href="../index.html">تسجيل الخروج</a></aside><section><div class="panel"><h2>كل الطلبات</h2><table class="table"><thead><tr><th>رقم الطلب</th><th>الخدمة</th><th>العميل</th><th>التاريخ</th><th>الحالة</th><th>إجراء</th></tr></thead><tbody id="adminRows">
@forelse($bookings as $b)
<tr>
<td>{{ $b->booking_code }}</td>
<td>{{ $b->service_name_snapshot }}</td>
<td>{{ $b->customer_name }}</td>
<td>{{ $b->booking_date ?: '—' }}</td>
<td><span class="status">{{ $b->status }}</span></td>
<td>{{ $b->provider_name ?: 'لم يُسند' }}</td>
</tr>
@empty
<tr><td colspan="6" class="muted">لا توجد طلبات بعد</td></tr>
@endforelse
</tbody></table></div></section></div>
@endsection
