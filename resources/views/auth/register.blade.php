@extends('layouts.carehub')

@section('title', 'إنشاء حساب | CareHub')

@section('content')
<section class="form-card">
<img class="auth-logo" src="{{ asset('assets/carehub-logo.png') }}?v=2" alt="CareHub" width="210" height="46">
<span class="eyebrow">انضم إلى CareHub</span>
<h1>إنشاء حساب جديد</h1>
<p class="muted">أنشئ حسابك وابدأ في الاستفادة من خدماتنا.</p>
@if ($errors->any())
<div class="notice" style="margin:12px 0;background:#fdecee;color:#a81727;border-color:#f7cfd4">
@foreach ($errors->all() as $error)
<div>{{ $error }}</div>
@endforeach
</div>
@endif
<form method="POST" action="{{ url('/register') }}" enctype="multipart/form-data">
@csrf
<div class="field">
<label for="role">نوع الحساب</label>
<select id="role" name="role">
<option value="customer" @selected(old('role') === 'customer')>عميل</option>
<option value="provider" @selected(old('role') === 'provider')>مقدم خدمة (يشمل التمريض)</option>
<option value="lab" @selected(old('role') === 'lab')>معمل طبي</option>
<option value="pharmacy" @selected(old('role') === 'pharmacy')>صيدلية</option>
</select>
</div>
<div class="two">
<div class="field"><label>الاسم بالكامل</label><input name="name" required value="{{ old('name') }}" placeholder="الاسم ثلاثي"></div>
<div class="field"><label>رقم الهاتف</label><input name="phone" type="tel" inputmode="numeric" pattern="01[0125][0-9]{8}" maxlength="11" required value="{{ old('phone') }}" placeholder="01012345678" title="أدخل رقم هاتف مصري صحيحًا من 11 رقمًا"></div>
</div>
<div class="field"><label>البريد الإلكتروني</label><input name="email" type="email" required value="{{ old('email') }}" placeholder="name@example.com"></div>
<div class="two">
<div class="field">
<label>المحافظة</label>
<select name="governorate">
@foreach (['الدقهلية', 'القاهرة', 'الجيزة', 'الإسكندرية'] as $gov)
<option value="{{ $gov }}" @selected(old('governorate', 'الدقهلية') === $gov)>{{ $gov }}</option>
@endforeach
</select>
</div>
<div class="field"><label>المنطقة</label><input name="area" required value="{{ old('area') }}" placeholder="المنصورة"></div>
</div>
<div class="two">
<div class="field"><label>كلمة المرور</label><input name="password" type="password" required minlength="6"></div>
<div class="field"><label>تأكيد كلمة المرور</label><input name="password_confirmation" type="password" required></div>
</div>

<div id="labFields" class="panel" hidden>
<h3>بيانات المعمل الطبي</h3>
<div class="field"><label>اسم المعمل *</label><input name="organization_name" required value="{{ old('organization_name') }}" placeholder="اسم المعمل"></div>
<div class="field"><label>عنوان المعمل *</label><input name="lab_address" required value="{{ old('lab_address') }}" placeholder="العنوان بالتفصيل"></div>
<div class="field"><label>أسعار الخدمات تبدأ من (جنيه) *</label><input name="lab_price" type="number" min="1" required value="{{ old('lab_price') }}" placeholder="150"></div>
<div class="field"><label>الخدمات المتاحة</label><input name="lab_services" value="{{ old('lab_services') }}" placeholder="تحاليل منزلية، صورة دم، سكر..."></div>
<p class="muted">تظهر بيانات المعمل للعملاء بعد اعتماد الإدارة لحساب المعمل.</p>
</div>

<div id="pharmacyFields" class="panel" hidden>
<h3>بيانات الصيدلية</h3>
<div class="field"><label>اسم الصيدلية *</label><input name="organization_name" required value="{{ old('organization_name') }}" placeholder="اسم الصيدلية"></div>
<div class="field"><label>عنوان الصيدلية *</label><input name="pharmacy_address" required value="{{ old('pharmacy_address') }}" placeholder="العنوان بالتفصيل"></div>
<div class="field"><label>الخدمات المتاحة</label><input name="pharmacy_services" value="{{ old('pharmacy_services') }}" placeholder="صرف الروشتات، توصيل الأدوية..."></div>
<p class="muted">يتم مراجعة بيانات الصيدلية واعتماد الحساب قبل استقبال الطلبات.</p>
</div>

<div id="providerFields" class="panel" hidden>
<h3>بيانات الملف المهني</h3>
<div class="two">
<div class="field"><label>النوع</label><select name="gender"><option value="female">أنثى</option><option value="male">ذكر</option></select></div>
<div class="field"><label>المؤهل الدراسي</label><input name="qualification" value="{{ old('qualification') }}" placeholder="بكالوريوس تمريض"></div>
<div class="field"><label>الجامعة / جهة الدراسة</label><input name="university" value="{{ old('university') }}"></div>
<div class="field"><label>سنوات الخبرة</label><input name="experience" type="number" min="0" value="{{ old('experience', 1) }}"></div>
<div class="field"><label>الخدمة الأساسية</label><select name="service"><option>رعاية كبار السن</option><option>مرافق منزلي</option></select></div>
<div class="field"><label>السعر</label><input name="price" type="number" min="1" required value="{{ old('price') }}" placeholder="250"></div>
<div class="field"><label>وحدة التسعير</label><select name="unit"><option>للساعة</option><option>للزيارة</option><option>لليوم</option><option>للطلب</option></select></div>
</div>
<div class="field"><label>نبذة مهنية</label><textarea name="bio" rows="3">{{ old('bio') }}</textarea></div>
<div class="field"><label>صورة شخصية واضحة (مطلوبة)</label><input name="photo" type="file" accept="image/*" required></div>
<p class="muted">سيتم مراجعة بياناتك ومستنداتك قبل إتاحة الملف للعملاء.</p>
</div>

<section class="booking-section signup-certificate" id="certificateFields" hidden aria-labelledby="certificate-heading">
<span class="eyebrow">مراجعة الحساب</span>
<h3 id="certificate-heading">الشهادة المهنية</h3>
<div class="field booking-upload">
<label for="certificate">ارفع الشهادة *</label>
<input id="certificate" name="certificate" type="file" accept="image/jpeg,image/png,image/webp,application/pdf" aria-describedby="certificate-hint" disabled>
<small id="certificate-hint" class="muted">صورة JPEG أو PNG أو WebP، أو ملف PDF. الحد الأقصى ٥ ميجابايت.</small>
<output id="certificate-file-name" for="certificate" aria-live="polite"></output>
</div>
<p class="muted">الشهادة متاحة للإدارة فقط للمراجعة. لن تتمكن من تسجيل الدخول قبل اعتماد الحساب.</p>
</section>
<button class="btn primary" style="width:100%">إنشاء الحساب</button>
</form>
<div class="form-foot">لديك حساب بالفعل؟ <a href="{{ url('/login') }}">تسجيل الدخول</a></div>
</section>
@endsection
