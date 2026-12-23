@extends('layouts.carehub')

@section('title', 'إدارة الخدمات | CareHub')

@section('content')
<div class="page-title"><h1>إدارة الخدمات</h1><p>إدارة ومتابعة منصة CareHub.</p></div><div class="sidebar-layout"><aside class="side"><div class="side-brand"><img src="{{ asset('assets/carehub-logo.png') }}?v=2" alt="CareHub" width="150" height="33"></div><b>الإدارة</b><a href="admin-dashboard.html">لوحة التحكم</a><a href="admin-users.html">المستخدمون</a><a href="admin-services.html">الخدمات</a><a href="admin-orders.html">الطلبات</a><a href="admin-complaints.html">الشكاوى والطوارئ</a><a href="../index.html">تسجيل الخروج</a></aside><section><div class="panel"><div class="section-head"><h2>الخدمات المتاحة</h2></div>
<details class="service-create">
<summary class="btn primary">＋ إضافة خدمة</summary>
<form method="POST" action="{{ url('/admin/services') }}">
@csrf
<div class="two">
<div class="field"><label>اسم الخدمة</label><input name="service_name" required maxlength="180"></div>
<div class="field"><label>التصنيف</label><input name="category" required maxlength="120"></div>
</div>
<div class="field"><label>السعر الافتراضي (ج.م)</label><input name="default_price" type="number" step="0.01" min="0"></div>
<div class="field"><label>الوصف</label><textarea name="description" rows="2" maxlength="2000"></textarea></div>
<input type="hidden" name="is_active" value="1">
<button class="btn primary" type="submit">حفظ الخدمة</button>
</form>
</details><table class="table"><thead><tr><th>الخدمة</th><th>التصنيف</th><th>السعر يبدأ من</th><th>الحالة</th><th>إجراء</th></tr></thead><tbody id="adminServiceRows">
@forelse($services as $s)
<tr>
<td>{{ $s->service_name }}</td>
<td>{{ $s->category }}</td>
<td>{{ $s->default_price ? $s->default_price.' ج.م' : 'حسب الطلب' }}</td>
<td><span class="status">{{ $s->is_active ? 'مفعّلة' : 'موقوفة' }}</span></td>
<td class="muted">{{ $s->description }}
<details>
<summary class="btn outline">تعديل</summary>
<form method="POST" action="{{ url('/admin/services/'.$s->id) }}">
@csrf
@method('PATCH')
<div class="two">
<div class="field"><label>اسم الخدمة</label><input name="service_name" value="{{ $s->service_name }}" required maxlength="180"></div>
<div class="field"><label>التصنيف</label><input name="category" value="{{ $s->category }}" required maxlength="120"></div>
</div>
<div class="field"><label>السعر الافتراضي (ج.م)</label><input name="default_price" type="number" step="0.01" min="0" value="{{ $s->default_price }}"></div>
<div class="field"><label>الوصف</label><textarea name="description" rows="2" maxlength="2000">{{ $s->description }}</textarea></div>
@if($s->is_active)<input type="hidden" name="is_active" value="1">@endif
<button class="btn primary" type="submit">حفظ التعديلات</button>
</form>
<form method="POST" action="{{ url('/admin/services/'.$s->id.'/toggle') }}">
@csrf
<button class="btn outline" type="submit">{{ $s->is_active ? 'إيقاف الخدمة' : 'إعادة التفعيل' }}</button>
</form>
</details>
</td>
</tr>
@empty
<tr><td colspan="5" class="muted">لا توجد خدمات مسجلة</td></tr>
@endforelse
</tbody></table></div></section></div>
@endsection

