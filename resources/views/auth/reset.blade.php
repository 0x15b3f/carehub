@extends('layouts.carehub')

@section('title', 'تعيين كلمة مرور جديدة | CareHub')

@section('content')
<section class="form-card">
<img class="auth-logo" src="{{ asset('assets/carehub-logo.png') }}?v=2" alt="CareHub" width="210" height="46">
<span class="eyebrow">خطوة واحدة</span>
<h1>تعيين كلمة مرور جديدة</h1>
<p class="muted">اختر كلمة مرور جديدة لحسابك.</p>
@if ($errors->any())
<div class="notice" style="margin:12px 0;background:#fdecee;color:#a81727;border-color:#f7cfd4">{{ $errors->first() }}</div>
@endif
<form method="POST" action="{{ route('password.update') }}">
@csrf
<input type="hidden" name="token" value="{{ $token }}">
<div class="field">
<label for="email">البريد الإلكتروني</label>
<input id="email" name="email" type="email" required value="{{ old('email', $email) }}">
</div>
<div class="field">
<label for="password">كلمة المرور الجديدة</label>
<input id="password" name="password" type="password" required minlength="6" autocomplete="new-password">
</div>
<div class="field">
<label for="password_confirmation">تأكيد كلمة المرور</label>
<input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
</div>
<button class="btn primary" style="width:100%">حفظ كلمة المرور</button>
</form>
<div class="form-foot"><a href="{{ route('login') }}">العودة إلى تسجيل الدخول</a></div>
</section>
@endsection
