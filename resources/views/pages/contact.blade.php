@extends('layouts.carehub')

@section('title', 'تواصل معنا | CareHub')

@section('content')
<section class="form-card"><span class="eyebrow">يسعدنا تواصلك</span><h1>تواصل مع فريق CareHub</h1><p class="muted">اكتب رسالتك وسنكون سعداء بمعرفة استفسارك.</p><form id="contactForm"><div class="field"><label for="contactName">الاسم</label><input id="contactName" name="name" required></div><div class="field"><label for="contactEmail">البريد الإلكتروني</label><input id="contactEmail" name="email" type="email" required></div><div class="field"><label for="contactSubject">موضوع الرسالة</label><input id="contactSubject" name="subject" required></div><div class="field"><label for="contactMessage">رسالتك</label><textarea id="contactMessage" name="message" rows="4" required></textarea></div><button class="btn primary" type="submit">إرسال الرسالة</button><p class="muted" id="contactNotice" role="status" style="margin-top:12px"></p></form></section>
@endsection
