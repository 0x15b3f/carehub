@extends('layouts.carehub')

@section('title', 'طلبات الأدوية | CareHub')

@section('content')
<div class="page-title"><h1>طلبات الأدوية</h1><p>أرسل طلب الدواء أو بيانات الوصفة وتابع التجهيز والتوصيل.</p></div><div class="sidebar-layout"><aside class="side"><div class="side-brand"><img src="{{ asset('assets/carehub-logo.png') }}?v=2" alt="CareHub" width="150" height="33"></div><b>العميل</b><a href="customer-dashboard.html">لوحة التحكم</a><a href="services.html">استعراض الخدمات</a><a href="providers.html">مقدمو الخدمات</a><a href="customer-orders.html">طلباتي</a><a href="lab-booking.html">حجز تحليل</a><a href="patient-reports.html">نتائج التحاليل</a><a href="customer-pharmacy-orders.html">طلب دواء</a><a href="favorites.html">المفضلة</a><a href="complaints.html">الشكاوى</a></aside><section><div class="panel"><h2>إرسال طلب دواء أو وصفة طبية</h2><form method="POST" action="{{ url('/bookings/pharmacy') }}">@csrf
@if($errors->any())<div class="notice" style="margin:0 0 12px;background:#fdecee;color:#a81727">{{ $errors->first() }}</div>@endif<div class="field"><label>اسم المريض</label><input name="patientName" required></div><div class="field"><label>الصيدلية</label><select name="pharmacy">
<option value="">بدون تحديد — تُسند لاحقًا</option>
@foreach($pharmacies as $pharmacy)
<option value="{{ $pharmacy->public_id }}">{{ $pharmacy->full_name }}</option>
@endforeach
</select></div><div class="field"><label>الأدوية المطلوبة</label><textarea name="medicines" placeholder="اسم الدواء والتركيز والكمية" required></textarea></div><div class="field"><label>بيانات الوصفة / ملاحظات</label><textarea name="prescription"></textarea></div><div class="field"><label>عنوان التوصيل</label><textarea name="address" required></textarea></div><div class="field"><label>رقم الهاتف</label><input name="phone" required></div><button class="btn primary" type="submit">إرسال طلب الدواء</button></form></div><div class="panel"><h2>طلباتي السابقة</h2><div id="customerPharmacyOrders">
@if($orders->isEmpty())
<p class="muted">لا توجد طلبات أدوية حتى الآن.</p>
@else
<div class="ch-table-scroll"><table class="table"><thead><tr><th>رقم الطلب</th><th>الصيدلية</th><th>المريض</th><th>الحالة</th><th>الإجمالي</th><th>التاريخ</th></tr></thead><tbody>
@foreach($orders as $o)
<tr>
<td>{{ $o->order_code }}</td>
<td>{{ $o->pharmacy_name ?: 'لم تُسند بعد' }}</td>
<td>{{ $o->patient_name }}</td>
<td><span class="status">{{ $o->status }}</span></td>
<td>{{ $o->total_amount ? $o->total_amount.' ج.م' : '—' }}</td>
<td>{{ ch_date($o->created_at, 'Y-m-d') }}</td>
</tr>
@endforeach
</tbody></table></div>
@endif
</div></div></section></div>
@endsection

