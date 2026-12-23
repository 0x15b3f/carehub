@extends('layouts.carehub')

@section('title', 'استعادة كلمة المرور | CareHub')

@section('content')
<section class="form-card">
<img class="auth-logo" src="{{ asset('assets/carehub-logo.png') }}?v=2" alt="CareHub" width="210" height="46">
<span class="eyebrow">استعادة الحساب</span>
<h1>استعادة كلمة المرور</h1>
<p class="muted">اكتب البريد الإلكتروني المسجل على حسابك، وسنرسل لك رابطًا لتعيين كلمة مرور جديدة.</p>
@if ($errors->any())
<div class="notice" style="margin:12px 0;background:#fdecee;color:#a81727;border-color:#f7cfd4">{{ $errors->first() }}</div>
@endif
<form method="POST" action="{{ route('password.email') }}">
@csrf
<div class="field">
<label for="email">البريد الإلكتروني</label>
<input id="email" name="email" type="email" required value="{{ old('email') }}" placeholder="name@example.com">
</div>
<button class="btn primary" style="width:100%">إرسال رابط الاستعادة</button>
</form>
@if(session('dev_link'))
<div class="notice" style="margin-top:14px;font-size:12px;line-height:1.9">
رابط إعادة تعيين كلمة المرور (يظهر محليًا فقط، ولا يظهر في الإنتاج):
<a href="{{ session('dev_link') }}" style="display:block;margin-top:6px;direction:ltr;text-align:left;word-break:break-all;font-weight:700">{{ session('dev_link') }}</a>
<span style="color:#6b7b86;font-size:11px">صلاحية الرابط ٦٠ دقيقة، ويعمل مرة واحدة فقط.</span>
</div>
@endif
<div class="form-foot"><a href="{{ route('login') }}">العودة إلى تسجيل الدخول</a></div>
</section>
@endsection
