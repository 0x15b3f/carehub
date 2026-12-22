@extends('layouts.carehub')

@section('title', 'تفاصيل الخدمة | CareHub')

@section('content')
<div class="page-title"><span class="eyebrow">الخطوة الأولى · تفاصيل الطلب</span><h1 id="serviceName">{{ $service['name'] }}</h1><p>راجع سعر الخدمة وأرفق صور العيب، ثم أرسل الطلب وتابع حالته من حسابك.</p></div>
<div class="grid grid-side-wide"><section class="panel"><div class="booking-service-art" aria-hidden="true">♡</div><h2 id="serviceTitle">{{ $service['name'] }}</h2><p class="muted" id="serviceDescription">{{ $service['description'] }}</p><h3>خطوات تنفيذ الطلب</h3><ol><li>تحديد تفاصيل ومكان وموعد الخدمة.</li><li>اختيار طريقة الدفع والتوقيت المطلوب.</li><li>مراجعة سعر الخدمة وإرفاق الصور.</li><li>إرسال الطلب ومتابعة الموافقة أو الرفض.</li></ol></section>
<section class="panel"><span class="eyebrow">بيانات الطلب</span><h2>تحديد احتياجك</h2>@if($service['id'] && $service['price'] !== null)<div class="booking-price"><span>سعر الخدمة</span><strong>{{ $service['price'] }} ج.م</strong></div><form enctype="multipart/form-data" method="POST" action="{{ url('/bookings/service') }}">@csrf
<input type="hidden" name="service_id" value="{{ $service['id'] }}">
<input type="hidden" name="provider" value="{{ request('provider') }}">
@if($errors->any())
<div class="notice" role="alert"><ul>
@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
</ul>أعد اختيار الصور قبل إرسال الطلب مرة أخرى.</div>
@endif
@if(session('status'))<p class="notice" role="status">{{ session('status') }}</p>@endif
<div class="field"><label for="bookingDate">تاريخ الخدمة المفضل *</label><input id="bookingDate" name="date" type="date" value="{{ old('date') }}" min="{{ now()->toDateString() }}" required></div>
<div class="field"><label for="bookingPhone">رقم الهاتف للتواصل *</label><input id="bookingPhone" name="phone" value="{{ old('phone') }}" required inputmode="numeric" maxlength="11" pattern="01[0125][0-9]{8}" placeholder="01XXXXXXXXX"></div>
<div class="field"><label for="bookingCity">المحافظة *</label><input id="bookingCity" name="city" required value="{{ old('city', 'الدقهلية') }}"></div>
<div class="field"><label for="bookingArea">المنطقة *</label><input id="bookingArea" name="area" value="{{ old('area') }}" required placeholder="المنصورة، حي الجامعة"></div>
<div class="field"><label for="bookingAddress">العنوان بالتفصيل *</label><textarea id="bookingAddress" name="address" required placeholder="الشارع ورقم العقار والدور">{{ old('address') }}</textarea></div>
<section class="booking-section" aria-labelledby="booking-payment-title">
<h3 id="booking-payment-title">الدفع</h3>
<div class="two">
<div class="field"><label for="bookingPaymentType">طريقة الدفع *</label><select id="bookingPaymentType" name="payment_type" required><option value="full" @selected(old('payment_type') === 'full')>المبلغ كامل</option><option value="deposit" @selected(old('payment_type') === 'deposit')>مبلغ مقدم</option></select></div>
<div class="field"><label for="bookingPaymentTiming">توقيت الدفع المطلوب *</label><select id="bookingPaymentTiming" name="payment_timing" required><option value="" @selected(!old('payment_timing')) disabled>اختر التوقيت</option><option value="now" @selected(old('payment_timing') === 'now')>الدفع الفوري</option><option value="later" @selected(old('payment_timing') === 'later')>الدفع لاحقًا</option></select></div>
</div>
<p class="muted">اختيار توقيت الدفع لا يخصم أي مبلغ ولا يؤكد السداد.</p>
<div class="field" id="bookingDepositField"><label for="bookingDeposit">مبلغ المقدم بالجنيه (عند اختيار مبلغ مقدم)</label><input id="bookingDeposit" type="number" name="deposit_amount" value="{{ old('deposit_amount') }}" min="0.01" step="0.01" inputmode="decimal" placeholder="مثال: 100"></div>
</section>
<section class="booking-section" aria-labelledby="booking-proof-title"><h3 id="booking-proof-title">العيب وصور الإثبات</h3>
<div class="field"><label for="bookingDefect">وصف العيب *</label><textarea id="bookingDefect" name="defect_description" rows="3" required maxlength="1000" placeholder="اكتب ما يحتاج إصلاحه بالتفصيل">{{ old('defect_description') }}</textarea></div>
<div class="field"><label for="bookingSize">مقاس العيب *</label><input id="bookingSize" name="defect_size" value="{{ old('defect_size') }}" required maxlength="60" placeholder="مثال: 50 سم × 30 سم"></div>
<div class="field booking-upload"><label for="bookingPhotos">صور الإثبات * (٤ صور على الأقل)</label><input id="bookingPhotos" type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple required aria-describedby="bookingPhotoHint"><small id="bookingPhotoHint" class="muted" style="display:block;margin-top:6px">أرفق من ٤ إلى ٨ صور، حتى ٥ ميجابايت للصورة. الصور متاحة للإدارة فقط. لا ترفع مستندات شخصية أو صورًا تكشف هوية أشخاص.</small><output id="bookingPhotoCount" for="bookingPhotos" aria-live="polite"></output></div>
</section>
<button class="btn primary" type="submit" style="width:100%">إرسال الطلب</button>
</form>
<script>
(() => {
    const payment = document.getElementById('bookingPaymentType');
    const deposit = document.getElementById('bookingDeposit');
    const depositField = document.getElementById('bookingDepositField');
    function updateDeposit() {
        const isDeposit = payment.value === 'deposit';
        depositField.hidden = !isDeposit;
        deposit.required = isDeposit;
        deposit.disabled = !isDeposit;
    }
    payment.addEventListener('change', updateDeposit);
    updateDeposit();
    const photos = document.getElementById('bookingPhotos');
    const countLabel = document.getElementById('bookingPhotoCount');
    photos.addEventListener('change', () => {
        const count = photos.files.length;
        countLabel.textContent = count ? `الصور المختارة: ${count.toLocaleString('ar-EG')}` : '';
    });
})();
</script>
@else<p class="notice">الحجز غير متاح حتى يُحدد سعر الخدمة.</p>@endif
</section></div>
@endsection
