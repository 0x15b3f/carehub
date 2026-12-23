@extends('layouts.carehub')

@section('title', 'طلبات الخدمات | CareHub')

@section('content')
<div class="page-title"><h1>طلبات الخدمات</h1><p>إدارة خدماتك ومتابعة طلبات العملاء.</p></div><div class="sidebar-layout"><aside class="side"><div class="side-brand"><img src="{{ asset('assets/carehub-logo.png') }}?v=2" alt="CareHub" width="150" height="33"></div><b>مقدم الخدمة</b><a href="provider-dashboard.html">لوحة التحكم</a><a href="provider-requests.html">الطلبات</a><a href="provider-profile.html">الملف الشخصي</a><a href="../index.html">تسجيل الخروج</a></aside><section><div class="panel"><h2>الطلبات الواردة</h2><table class="table"><thead><tr><th>رقم الطلب</th><th>الخدمة</th><th>العميل</th><th>التاريخ</th><th>الحالة</th><th>إجراء</th></tr></thead><tbody id="providerRows">
@forelse($bookings as $b)
<tr>
<td>{{ $b->booking_code }}</td>
<td>{{ $b->service_name_snapshot }}</td>
<td>{{ $b->customer_name }}</td>
<td>{{ $b->booking_date ?: '—' }}</td>
<td><span class="status">{{ $b->status }}</span></td>
<td>{{ $b->is_urgent ? 'طلب عاجل' : 'طلب عادي' }}</td>
</tr>
@empty
<tr><td colspan="6" class="muted">لا توجد طلبات مسندة إليك حتى الآن</td></tr>
@endforelse
</tbody></table></div></section></div>
@endsection
