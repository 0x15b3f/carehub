@extends('layouts.carehub')

@section('title', 'الشكاوى والطوارئ | CareHub')

@section('content')
<div class="page-title"><h1>الشكاوى والطوارئ</h1><p>متابعة شكاوى العملاء والطلبات الطارئة من مكان واحد.</p></div>
<div class="sidebar-layout">
<aside class="side"><b>الإدارة</b>
<a href="admin-dashboard.html">لوحة التحكم</a><a href="admin-users.html">المستخدمون</a><a href="admin-services.html">الخدمات</a><a href="admin-orders.html">الطلبات</a><a class="active" href="admin-complaints.html">الشكاوى والطوارئ</a><a href="../index.html">تسجيل الخروج</a>
</aside>
<section>
<div class="panel"><h2>الشكاوى الواردة</h2><p class="muted">راجع تفاصيل الشكوى، ثم اكتب رد الإدارة لإغلاقها وإخطار العميل.</p><div id="adminComplaintList">
@if($complaints->isEmpty())
<p class="muted">لا توجد شكاوى واردة.</p>
@else
<div class="ch-table-scroll"><table class="table"><thead><tr><th>رقم الشكوى</th><th>النوع</th><th>التفاصيل</th><th>الحالة</th><th>التاريخ</th></tr></thead><tbody>
@foreach($complaints as $c)
<tr>
<td>{{ $c->complaint_code }}</td>
<td>{{ $c->complaint_type }}</td>
<td>{{ \Illuminate\Support\Str::limit($c->details, 90) }}</td>
<td><span class="status">{{ $c->status }}</span></td>
<td>{{ ch_date($c->created_at, 'Y-m-d') }}</td>
</tr>
@endforeach
</tbody></table></div>
@endif
</div></div>
<div class="panel"><h2>الطلبات الطارئة</h2><p class="muted">طلبات الطوارئ المرسلة من العملاء والزوار.</p><div id="adminEmergencyList">
@if($emergencies->isEmpty())
<p class="muted">لا توجد طلبات طارئة.</p>
@else
<div class="ch-table-scroll"><table class="table"><thead><tr><th>رقم المتابعة</th><th>الخدمة</th><th>المدينة</th><th>الحالة</th><th>التاريخ</th></tr></thead><tbody>
@foreach($emergencies as $e)
<tr>
<td>{{ $e->request_code }}</td>
<td>{{ $e->service_type }}</td>
<td>{{ $e->city }}</td>
<td><span class="status">{{ $e->status }}</span></td>
<td>{{ ch_date($e->created_at, 'Y-m-d') }}</td>
</tr>
@endforeach
</tbody></table></div>
@endif
</div></div>
</section>
</div>
@endsection
