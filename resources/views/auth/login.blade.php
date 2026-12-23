@extends('layouts.carehub')

@section('title', 'تسجيل الدخول | CareHub')

@section('content')
<section class="form-card">
<img class="auth-logo" src="{{ asset('assets/carehub-logo.png') }}?v=2" alt="CareHub" width="210" height="46">
<span class="eyebrow">مرحباً بعودتك</span>
<h1>تسجيل الدخول</h1>
<p class="muted">أدخل بياناتك للوصول إلى حسابك.</p>
@if ($errors->any())
<div class="notice" style="margin:12px 0;background:#fdecee;color:#a81727;border-color:#f7cfd4">{{ $errors->first() }}</div>
@endif
<form method="POST" action="{{ url('/login') }}">
@csrf
<div class="field">
<label for="role">نوع الحساب</label>
<select name="role" id="role">
<option value="customer" @selected(old('role', request('role')) === 'customer')>عميل</option>
<option value="provider" @selected(old('role', request('role')) === 'provider')>مقدم خدمة</option>
<option value="lab" @selected(old('role', request('role')) === 'lab')>معمل طبي</option>
<option value="pharmacy" @selected(old('role', request('role')) === 'pharmacy')>صيدلية</option>
<option value="admin" @selected(old('role', request('role')) === 'admin')>إدارة</option>
</select>
</div>
<div class="field">
<label for="email">البريد الإلكتروني</label>
<input id="email" name="email" type="email" required value="{{ old('email') }}" placeholder="name@example.com">
</div>
<div class="field">
<label for="password">كلمة المرور</label>
<input id="password" name="password" type="password" required placeholder="أدخل كلمة المرور">
</div>
<button class="btn primary" style="width:100%">تسجيل الدخول</button>
</form>
<div class="form-foot">ليس لديك حساب؟ <a href="{{ url('/register') }}">إنشاء حساب جديد</a></div>
<div class="form-foot"><a href="{{ route('password.request') }}">نسيت كلمة المرور؟</a></div>
</section>
@endsection
