@extends('layouts.carehub')

@section('title', 'إدارة المستخدمين | CareHub')

@section('content')
<div class="page-title"><h1>إدارة المستخدمين</h1><p>إدارة ومتابعة منصة CareHub.</p></div><div class="sidebar-layout"><aside class="side"><div class="side-brand"><img src="{{ asset('assets/carehub-logo.png') }}?v=2" alt="CareHub" width="150" height="33"></div><b>الإدارة</b><a href="admin-dashboard.html">لوحة التحكم</a><a href="admin-users.html">المستخدمون</a><a href="admin-services.html">الخدمات</a><a href="admin-orders.html">الطلبات</a><a href="admin-complaints.html">الشكاوى والطوارئ</a><a href="../index.html">تسجيل الخروج</a></aside><section>
@if($editUser)
<div class="panel" id="admin-user-edit">
<h2>تعديل حساب: {{ $editUser->full_name }}</h2>
<form method="POST" action="{{ url('/admin/users/'.$editUser->public_id) }}">
@csrf
@method('PATCH')
<div class="two">
<div class="field"><label>الاسم بالكامل</label><input name="full_name" value="{{ $editUser->full_name }}" required></div>
<div class="field"><label>البريد الإلكتروني (معرف الدخول)</label><input name="email" type="email" value="{{ $editUser->email }}" required></div>
</div>
<div class="two">
<div class="field"><label>رقم الهاتف</label><input name="phone" value="{{ $editUser->phone }}" required></div>
<div class="field"><label>النوع</label><select name="gender"><option value="">غير محدد</option>@foreach(['male' => 'ذكر', 'female' => 'أنثى', 'other' => 'آخر', 'not_specified' => 'غير محدد'] as $key => $label)<option value="{{ $key }}" @selected($editUser->gender === $key)>{{ $label }}</option>@endforeach</select></div>
</div>
<div class="two">
<div class="field"><label>نوع الحساب</label><select name="role">@foreach(\App\Models\User::ROLES as $key => $label)<option value="{{ $key }}" @selected($editUser->role === $key)>{{ $label }}</option>@endforeach</select></div>
<div class="field"><label>حالة الحساب</label><select name="status">@foreach(\App\Models\User::STATUSES as $key => $label)<option value="{{ $key }}" @selected($editUser->status === $key)>{{ $label }}</option>@endforeach</select></div>
</div>
<div class="two">
<div class="field"><label>المحافظة</label><input name="governorate" value="{{ $editUser->governorate }}" required></div>
<div class="field"><label>المدينة</label><input name="city" value="{{ $editUser->city }}" required></div>
</div>
<div class="two">
<div class="field"><label>المنطقة</label><input name="area" value="{{ $editUser->area }}"></div>
<div class="field"><label>سبب الرفض أو الإيقاف (اختياري)</label><input name="rejection_reason" value="{{ $editUser->rejection_reason }}" maxlength="500"></div>
</div>
<div class="field"><label>العنوان</label><textarea name="address" rows="2">{{ $editUser->address }}</textarea></div>
<button class="btn primary" type="submit">حفظ التعديلات</button>
<a class="btn outline" href="{{ url('/pages/admin-users') }}">إلغاء</a>
</form>
</div>
<div class="panel">
<h2>كلمة مرور {{ $editUser->full_name }}</h2>
<form method="POST" action="{{ url('/admin/users/'.$editUser->public_id.'/password') }}">
@csrf
<div class="field"><label>كلمة مرور جديدة (٦ أحرف على الأقل)</label><input type="password" name="password" minlength="6" maxlength="100" required autocomplete="new-password"></div>
<button class="btn secondary" type="submit">تعيين كلمة المرور</button>
</form>
<form method="POST" action="{{ url('/admin/users/'.$editUser->public_id) }}" onsubmit="return confirm('تأكيد حذف هذا الحساب؟ سيُخفى الحساب وتبقى طلباته وسجلاته.')">
@csrf
@method('DELETE')
<button class="btn outline" type="submit">حذف الحساب</button>
</form>
</div>
@endif
<div class="panel">
<form method="GET" action="{{ url('/pages/admin-users') }}">
<div class="two">
<div class="field"><label>بحث</label><input name="q" value="{{ $filters['q'] }}" placeholder="الاسم أو البريد أو الهاتف"></div>
<div class="field"><label>نوع الحساب</label><select name="role">
<option value="">كل الأنواع</option>
@foreach(\App\Models\User::ROLES as $key => $label)
<option value="{{ $key }}" @selected($filters['role'] === $key)>{{ $label }}</option>
@endforeach
</select></div>
</div>
<div class="two">
<div class="field"><label>الحالة</label><select name="status">
<option value="">كل الحالات</option>
@foreach(\App\Models\User::STATUSES as $key => $label)
<option value="{{ $key }}" @selected($filters['status'] === $key)>{{ $label }}</option>
@endforeach
</select></div>
<div class="field"><label>تصفية</label><button class="btn primary" type="submit">تطبيق</button> <a class="btn outline" href="{{ url('/pages/admin-users') }}">مسح</a></div>
</div>
</form>
</div>
<div class="panel"><h2>المستخدمون ومقدمو الخدمات</h2><div class="ch-table-scroll"><table class="table"><thead><tr><th>الاسم</th><th>البريد الإلكتروني</th><th>نوع الحساب</th><th>الحالة</th><th>إجراء</th></tr></thead><tbody id="adminUsersRows">
@forelse($users as $u)
<tr>
<td>{{ $u->full_name }}</td>
<td>{{ $u->email }}</td>
<td>{{ $u->roleLabel() }}</td>
<td><span class="status">{{ $u->statusLabel() }}</span></td>
<td>
@if($u->needsApproval() && $u->certificate_path)
<a class="btn outline" href="{{ route('admin.users.certificate', $u->public_id) }}">تنزيل الشهادة</a>
@elseif($u->needsApproval() && $u->status === 'pending')
<small class="muted">لا توجد شهادة مرفقة</small>
@endif
@if($u->needsApproval() && $u->status === 'pending')
<form method="POST" action="{{ url('/admin/users/'.$u->public_id.'/status') }}" style="display:inline">
@csrf
<input type="hidden" name="status" value="approved">
<button class="btn secondary" type="submit">اعتماد</button>
</form>
<details style="display:inline-block;vertical-align:top">
<summary class="btn outline">رفض</summary>
<form method="POST" action="{{ url('/admin/users/'.$u->public_id.'/status') }}" class="reject-form">
@csrf
<input type="hidden" name="status" value="rejected">
<div class="field"><label>سبب الرفض (مطلوب)</label><input name="rejection_reason" maxlength="500" required></div>
<button class="btn outline" type="submit">تأكيد الرفض</button>
</form>
</details>
@elseif(in_array($u->role, ['provider', 'lab', 'pharmacy'], true) && in_array($u->status, ['approved', 'active'], true))
<form method="POST" action="{{ url('/admin/users/'.$u->public_id.'/status') }}" style="display:inline">
@csrf
<input type="hidden" name="status" value="suspended">
<button class="btn outline" type="submit">إيقاف</button>
</form>
@endif
<a class="btn outline" href="{{ url('/pages/admin-users') }}?edit={{ $u->public_id }}#admin-user-edit">تعديل</a>
</td>
</tr>
@empty
<tr><td colspan="5" class="muted">لا يوجد مستخدمون مسجلون بعد</td></tr>
@endforelse
</tbody></table></div></div>
</section></div>
@endsection
