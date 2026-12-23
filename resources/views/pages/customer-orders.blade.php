@extends('layouts.carehub')

@section('title', 'طلباتي | CareHub')

@section('content')
<div class="page-title"><h1>طلباتي</h1><p>تابع حالة جميع طلباتك</p></div><div class="sidebar-layout"><aside class="side"><div class="side-brand"><img src="{{ asset('assets/carehub-logo.png') }}?v=2" alt="CareHub" width="150" height="33"></div><b>حساب العميل</b><a class="active" href="customer-dashboard.html">لوحة التحكم</a><a href="customer-orders.html">طلباتي</a><a href="customer-profile.html">الملف الشخصي</a><a href="services.html">استعراض الخدمات</a><a href="providers.html">مقدمو الخدمات</a><a href="favorites.html">المفضلة</a><a href="notifications.html">الإشعارات</a><a href="complaints.html">الشكاوى والدعم</a><a href="../index.html" onclick="chLogout()">تسجيل الخروج</a></aside><section><div class="panel"><div class="section-head"><h2>سجل الطلبات</h2><a class="btn primary" href="services.html">طلب خدمة جديدة</a></div><table class="table"><thead><tr><th>رقم الطلب</th><th>الخدمة</th><th>العميل</th><th>التاريخ</th><th>الحالة</th><th>مقدم الخدمة والتواصل</th></tr></thead><tbody id="ordersRows">
@forelse($bookings as $b)
<tr>
<td>{{ $b->booking_code }}</td>
<td>{{ $b->service_name_snapshot }}</td>
<td>{{ $b->customer_name }}</td>
<td>{{ $b->booking_date ?: '—' }}</td>
<td><span class="status">{{ $b->status }}</span>
@if(! empty($b->payment_type))
<br><span class="muted">{{ $b->payment_type === 'deposit' ? 'مقدم ' . $b->deposit_amount . ' ج.م' : 'المبلغ كامل' }} · {{ $b->payment_timing === 'now' ? 'دفع فوري مطلوب' : 'دفع لاحق مطلوب' }}</span>
@endif
</td>
<td>{{ $b->provider_name ?: 'لم يُسند بعد' }}</td>
</tr>
@empty
<tr><td colspan="6" class="muted">لا توجد طلبات حتى الآن</td></tr>
@endforelse
</tbody></table></div><div class="panel"><h2>متابعة الطلبات الطارئة</h2><div id="customerEmergencyOrders">
@if($emergencies->isEmpty())
<p class="muted">لا توجد طلبات عاجلة مرتبطة بحسابك.</p>
@else
<div class="ch-table-scroll"><table class="table"><thead><tr><th>رقم المتابعة</th><th>الخدمة</th><th>المدينة</th><th>الحالة</th><th>التاريخ</th></tr></thead><tbody>
@foreach($emergencies as $e)
<tr><td>{{ $e->request_code }}</td><td>{{ $e->service_type }}</td><td>{{ $e->city }}</td><td><span class="status">{{ $e->status }}</span></td><td>{{ ch_date($e->created_at, 'Y-m-d') }}</td></tr>
@endforeach
</tbody></table></div>
@endif
</div></div><div class="panel"><h2>تقييم طلب مكتمل</h2><form data-readonly><div class="field"><label>رقم الطلب المكتمل</label><select name="orderId" id="reviewOrder" required>
@forelse($completed as $b)
<option value="{{ $b->booking_code }}">{{ $b->booking_code }} — {{ $b->service_name_snapshot }}</option>
@empty
<option value="">لا توجد طلبات مكتملة</option>
@endforelse
</select></div><div class="field"><label>التقييم</label><select name="rating" required><option value="5">5 - ممتاز</option><option value="4">4 - جيد جدًا</option><option value="3">3 - جيد</option><option value="2">2 - مقبول</option><option value="1">1 - ضعيف</option></select></div><div class="field"><label>تعليقك</label><textarea name="comment" rows="2"></textarea></div><button class="btn primary">إرسال التقييم</button></form><div id="reviewHistory">
@if($reviews->isEmpty())
<p class="muted">لم تُسجل تقييمات بعد.</p>
@else
<div class="ch-table-scroll"><table class="table"><thead><tr><th>الطلب</th><th>التقييم</th><th>التعليق</th><th>التاريخ</th></tr></thead><tbody>
@foreach($reviews as $r)
<tr><td>{{ $r->booking_code ?: '—' }}</td><td>{{ $r->rating }} / 5</td><td>{{ $r->comment ?: '—' }}</td><td>{{ ch_date($r->created_at, 'Y-m-d') }}</td></tr>
@endforeach
</tbody></table></div>
@endif
</div></div></section></div>
@endsection
