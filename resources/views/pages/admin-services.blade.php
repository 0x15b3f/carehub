@extends('layouts.carehub')

@section('title', 'إدارة الخدمات | CareHub')

@section('content')
<div class="page-title"><h1>إدارة الخدمات</h1><p>إدارة ومتابعة منصة CareHub.</p></div><div class="sidebar-layout"><aside class="side"><b>الإدارة</b><a href="admin-dashboard.html">لوحة التحكم</a><a href="admin-users.html">المستخدمون</a><a href="admin-services.html">الخدمات</a><a href="admin-orders.html">الطلبات</a><a href="admin-complaints.html">الشكاوى والطوارئ</a><a href="../index.html">تسجيل الخروج</a></aside><section><div class="panel"><div class="section-head"><h2>الخدمات المتاحة</h2><button class="btn primary" onclick="chNotImplemented()">＋ إضافة خدمة</button></div><table class="table"><thead><tr><th>الخدمة</th><th>التصنيف</th><th>السعر يبدأ من</th><th>الحالة</th><th>إجراء</th></tr></thead><tbody id="adminServiceRows">
@forelse($services as $s)
<tr>
<td>{{ $s->service_name }}</td>
<td>{{ $s->category }}</td>
<td>{{ $s->default_price ? $s->default_price.' ج.م' : 'حسب الطلب' }}</td>
<td><span class="status">{{ $s->is_active ? 'مفعّلة' : 'موقوفة' }}</span></td>
<td class="muted">{{ $s->description }}</td>
</tr>
@empty
<tr><td colspan="5" class="muted">لا توجد خدمات مسجلة</td></tr>
@endforelse
</tbody></table></div></section></div>
@endsection
