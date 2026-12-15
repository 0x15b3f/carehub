@extends('layouts.carehub')

@section('title', 'من نحن | CareHub')

@section('content')
<section class="hero"><div><span class="eyebrow">عن CareHub</span><h1>رعاية وخدمات أقرب إليك</h1><p>منصة تساعد الأفراد والأسر على الوصول إلى مجموعة من الخدمات المنزلية والشخصية بسهولة، مع تنظيم الطلبات والتواصل مع مقدمي الخدمات.</p><div class="actions"><a class="btn primary" href="services.html">تعرّف على الخدمات</a><a class="btn secondary" href="contact.html">تواصل معنا</a></div></div><div class="hero-art"><img class="hero-logo-img" src="{{ asset('assets/carehub-logo-light.png') }}" alt="CareHub"></div></section><div class="section-head"><h2>كيف تساعدك CareHub؟</h2></div><div class="grid"><div class="card"><div class="service-icon">⌕</div><h3>استعراض الخدمات</h3><p>التعرف على الخدمات المتاحة واختيار ما يناسب احتياجاتك.</p></div><div class="card"><div class="service-icon">✓</div><h3>تنظيم الطلبات</h3><p>إرسال تفاصيل الطلب ومتابعة حالته من خلال المنصة.</p></div><div class="card"><div class="service-icon">♡</div><h3>التواصل والتقييم</h3><p>متابعة الخدمة وإتاحة تقييم التجربة بعد إتمامها.</p></div></div>
@endsection

