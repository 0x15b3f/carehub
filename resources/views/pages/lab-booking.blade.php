@extends('layouts.carehub')

@section('title', 'حجز تحليل طبي | CareHub')

@section('content')
<div class="page-title"><span class="eyebrow">الخدمات الطبية</span><h1>المعامل والتحاليل المنزلية</h1><p>قارن بين المعامل المعتمدة، وتعرّف على الموقع والأسعار ووسائل التواصل قبل اختيار المعمل.</p></div>
<div class="panel"><div class="section-head"><div><h2>قائمة المعامل المتاحة</h2><p class="muted">تظهر هنا حسابات المعامل التي تم تسجيلها واعتمادها على المنصة.</p></div><input id="labSearch" class="searchbox" placeholder="ابحث باسم المعمل أو المنطقة" oninput="renderLabDirectory()"></div><div id="labDirectory" class="grid grid3">
@forelse($labs as $lab)
<article class="card" data-search="{{ $lab['search'] }}">
<h3>{{ $lab['name'] }}</h3>
<p class="muted">{{ $lab['area'] }} · {{ $lab['city'] }}</p>
<p class="muted">{{ $lab['description'] ?: 'تحاليل منزلية وسحب عينات' }}</p>
<div class="price">{{ $lab['price'] ? 'تبدأ من '.$lab['price'].' جنيه' : 'السعر حسب التحليل' }}</div>
<p class="muted">☎ {{ $lab['phone'] ?: '—' }} · ✉ {{ $lab['email'] ?: '—' }}</p>
<span class="verify">✓ معتمد</span>
</article>
@empty
<p class="muted">لا توجد معامل معتمدة بعد.</p>
@endforelse
</div></div>
<div class="sidebar-layout" style="margin-top:22px"><aside class="side"><div class="side-brand"><img src="{{ asset('assets/carehub-logo.png') }}?v=2" alt="CareHub" width="150" height="33"></div><b>العميل</b><a href="customer-dashboard.html">لوحة التحكم</a><a href="services.html">استعراض الخدمات</a><a href="providers.html">مقدمو الخدمات</a><a href="customer-orders.html">طلباتي</a><a href="lab-booking.html">حجز تحليل</a><a href="patient-reports.html">نتائج التحاليل</a></aside><section><div class="panel"><h2>إرسال طلب حجز تحليل</h2><p class="muted">اختر المعمل من القائمة أولاً، أو حدد أن الطلب لمعمل يتم ترشيحه لاحقاً.</p><form method="POST" action="{{ url('/bookings/lab') }}">@csrf
@if($errors->any())<div class="notice" style="margin:0 0 12px;background:#fdecee;color:#a81727">{{ $errors->first() }}</div>@endif<div class="field"><label>المعمل المختار *</label><select name="labId" id="labSelect" required>
<option value="">اختر المعمل</option>
@foreach($labs as $lab)
<option value="{{ $lab['id'] }}">{{ $lab['name'] }} — {{ $lab['area'] }}</option>
@endforeach
</select><input type="hidden" name="labName" id="selectedLabName"></div><div id="selectedLabSummary" class="notice" hidden></div><div class="field"><label>اسم المريض *</label><input name="patientName" required></div><div class="field"><label>التحاليل المطلوبة *</label><textarea name="tests" placeholder="مثال: صورة دم كاملة، سكر صائم" required></textarea></div><div class="field"><label>نوع الخدمة *</label><select name="serviceType"><option>سحب عينة من المنزل</option><option>زيارة المعمل</option></select></div><div class="field"><label>العنوان بالتفصيل *</label><textarea name="address" required></textarea></div><div class="field"><label>رقم الهاتف *</label><input name="phone" required inputmode="numeric" maxlength="11" pattern="01[0125][0-9]{8}" placeholder="01XXXXXXXXX"></div><div class="field"><label>التاريخ المفضل *</label><input type="date" name="date" required></div><div class="field"><label>ملاحظات</label><textarea name="notes"></textarea></div><button class="btn primary" type="submit">إرسال طلب الحجز</button></form></div><div class="panel"><h2>حجوزاتي السابقة ومتابعة الحالة</h2><div id="customerLabBookings">
@if($bookings->isEmpty())
<p class="muted">لا توجد حجوزات تحاليل حتى الآن.</p>
@else
<div class="ch-table-scroll"><table class="table"><thead><tr><th>رقم الحجز</th><th>المعمل</th><th>المريض</th><th>الموعد</th><th>الحالة</th></tr></thead><tbody>
@foreach($bookings as $b)
<tr><td>{{ $b->booking_code }}</td><td>{{ $b->lab_name ?: 'لم يُسند بعد' }}</td><td>{{ $b->patient_name }}</td><td>{{ $b->appointment_date ?: '—' }}</td><td><span class="status">{{ $b->status }}</span></td></tr>
@endforeach
</tbody></table></div>
@endif
</div></div></section></div>

@endsection

