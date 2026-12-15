@extends('layouts.carehub')

@section('title', 'تفاصيل الخدمة | CareHub')

@section('content')
<div class="page-title"><span class="eyebrow">الخطوة الأولى · تفاصيل الطلب</span><h1 id="serviceName">{{ $service['name'] }}</h1><p>أدخل بيانات الطلب أولاً، ثم اختر مقدم الخدمة المناسب وراجع سعره وموقعه ووسائل التواصل المتاحة.</p></div>
<div class="grid grid-side-wide"><section class="panel"><div class="hero-art" style="height:210px;color:#fff">♡</div><h2 id="serviceTitle">{{ $service['name'] }}</h2><p class="muted" id="serviceDescription">{{ $service['description'] }}</p><h3>خطوات تنفيذ الطلب</h3><ol><li>تحديد تفاصيل ومكان وموعد الخدمة.</li><li>استعراض مقدمي الخدمة المتاحين.</li><li>مقارنة الأسعار والملفات ووسائل التواصل.</li><li>إرسال الطلب ومتابعة الموافقة أو الرفض.</li></ol></section>
<section class="panel"><span class="eyebrow">بيانات الطلب</span><h2>تحديد احتياجك</h2><form method="POST" action="{{ url('/bookings/service') }}">@csrf
<input type="hidden" name="service_id" value="{{ $service['id'] }}">
<input type="hidden" name="provider" value="{{ request('provider') }}">
@if($errors->any())<div class="notice" style="margin:0 0 12px;background:#fdecee;color:#a81727">{{ $errors->first() }}</div>@endif<div class="field"><label>تاريخ الخدمة المفضل *</label><input id="bookingDate" name="date" type="date" required></div><div class="field"><label>رقم الهاتف للتواصل *</label><input id="bookingPhone" name="phone" required inputmode="numeric" maxlength="11" pattern="01[0125][0-9]{8}" placeholder="01XXXXXXXXX"></div><div class="field"><label>المحافظة *</label><input id="bookingCity" name="city" required value="الدقهلية"></div><div class="field"><label>المنطقة *</label><input id="bookingArea" name="area" required placeholder="المنصورة – حي الجامعة"></div><div class="field"><label>العنوان بالتفصيل *</label><textarea id="bookingAddress" name="address" required placeholder="الشارع ورقم العقار والدور"></textarea></div><div class="field"><label>تفاصيل إضافية</label><textarea id="bookingNotes" name="notes" rows="3" placeholder="اكتب أي تفاصيل تساعد مقدم الخدمة"></textarea></div><button class="btn primary" type="submit" style="width:100%">إرسال الطلب</button></form></section></div>

@endsection

