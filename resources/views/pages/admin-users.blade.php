@extends('layouts.carehub')

@section('title', 'إدارة المستخدمين | CareHub')

@section('content')
<div class="page-title"><h1>إدارة المستخدمين</h1><p>إدارة ومتابعة منصة CareHub.</p></div><div class="sidebar-layout"><aside class="side"><b>الإدارة</b><a href="admin-dashboard.html">لوحة التحكم</a><a href="admin-users.html">المستخدمون</a><a href="admin-services.html">الخدمات</a><a href="admin-orders.html">الطلبات</a><a href="admin-complaints.html">الشكاوى والطوارئ</a><a href="../index.html">تسجيل الخروج</a></aside><section><div class="panel"><h2>المستخدمون ومقدمو الخدمات</h2><table class="table"><thead><tr><th>الاسم</th><th>البريد الإلكتروني</th><th>نوع الحساب</th><th>الحالة</th><th>إجراء</th></tr></thead><tbody id="adminUsersRows">
@forelse($users as $u)
<tr>
<td>{{ $u->full_name }}</td>
<td>{{ $u->email }}</td>
<td>{{ $u->roleLabel() }}</td>
<td><span class="status">{{ $u->statusLabel() }}</span></td>
<td>
@if(in_array($u->role, ['provider', 'lab', 'pharmacy'], true) && $u->status === 'pending')
<form method="POST" action="{{ url('/admin/users/'.$u->public_id.'/status') }}" style="display:inline">
@csrf
<input type="hidden" name="status" value="approved">
<button class="btn secondary" type="submit">اعتماد</button>
</form>
<form method="POST" action="{{ url('/admin/users/'.$u->public_id.'/status') }}" style="display:inline">
@csrf
<input type="hidden" name="status" value="rejected">
<button class="btn outline" type="submit">رفض</button>
</form>
@elseif(in_array($u->role, ['provider', 'lab', 'pharmacy'], true) && in_array($u->status, ['approved', 'active'], true))
<form method="POST" action="{{ url('/admin/users/'.$u->public_id.'/status') }}" style="display:inline">
@csrf
<input type="hidden" name="status" value="suspended">
<button class="btn outline" type="submit">إيقاف</button>
</form>
@endif
</td>
</tr>
@empty
<tr><td colspan="5" class="muted">لا يوجد مستخدمون مسجلون بعد</td></tr>
@endforelse
</tbody></table></div></section></div>
@endsection
