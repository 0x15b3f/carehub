@extends('layouts.carehub')

@section('title', 'لوحة مقدم الخدمة | CareHub')

@section('content')
<div class="page-title"><h1>لوحة مقدم الخدمة</h1><p>إدارة خدماتك ومتابعة طلبات العملاء.</p></div><div class="sidebar-layout"><aside class="side"><div class="side-brand"><img src="{{ asset('assets/carehub-logo.png') }}?v=2" alt="CareHub" width="150" height="33"></div><b>مقدم الخدمة</b><a class="active" href="provider-dashboard.html">لوحة التحكم</a><a href="provider-requests.html">الطلبات</a><a href="provider-profile.html">الملف الشخصي</a><a href="../index.html">تسجيل الخروج</a></aside><section>
<div class="panel">
<h2>أهلاً {{ $user->full_name }}</h2>
<p class="muted">تم تفعيل حسابك كمقدم خدمة على CareHub. هذه صفحة الترحيب فقط في هذه المرحلة.</p>
<div class="two" style="margin-top:14px">
<div class="field"><label>نوع الحساب</label><input value="{{ $user->roleLabel() }}" disabled></div>
<div class="field"><label>حالة الحساب</label><input value="{{ $user->statusLabel() }}" disabled></div>
</div>
<div class="field"><label>الخدمة المسجلة</label><input value="{{ $profile->service_name ?? 'لم تُحدد بعد' }}" disabled></div>
<p class="muted" style="margin-top:10px">ستظهر طلبات العملاء هنا بعد تفعيل دورة الطلبات لمقدمي الخدمة. حتى ذلك الحين يمكنك مراجعة ملفك الشخصي.</p>
<a class="btn primary" href="provider-profile.html">ملفي الشخصي</a>
</div>
</section></div>
@endsection
