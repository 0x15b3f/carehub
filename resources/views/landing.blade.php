@extends('layouts.carehub')

@section('title', 'البداية | CareHub')

@section('content')
<section class="hero" style="margin-top: 34px">
        <div>
          <span class="eyebrow"
            >منصة متكاملة للرعاية والخدمات الصحية والمنزلية</span
          >
          <h1>رعايتك وراحة بيتك<br />في مكان واحد</h1>
          <p>
            CareHub تساعدك على الوصول إلى خدمات منزلية وصحية متنوعة، والتواصل مع
            مقدمي الخدمات ومتابعة طلباتك بسهولة.
          </p>
          <div class="actions">
            <a class="btn primary" href="pages/home.html">الدخول إلى الموقع</a
            ><a class="btn secondary" href="pages/services.html"
              >استكشف الخدمات</a
            >
          </div>
        </div>
        <div class="hero-art"><img class="hero-logo-img" src="{{ asset('assets/carehub-logo-light.png') }}" alt="CareHub"></div>
      </section>
      <section class="stats">
        <div class="stat"><strong>8</strong><span>مجالات للخدمات</span></div>
        <div class="stat">
          <strong>سهولة</strong><span>في تقديم الطلبات</span>
        </div>
        <div class="stat"><strong>متابعة</strong><span>لحالة الطلب</span></div>
        <div class="stat">
          <strong>CareHub</strong><span>رعاية أقرب إليك</span>
        </div>
      </section>
      <section class="panel" style="text-align: center">
        <h2>ابدأ من المكان المناسب لك</h2>
        <p class="muted">
          تعرّف على الخدمات المتاحة أو انتقل إلى الصفحة الرئيسية لاستكشاف
          المنصة.
        </p>
        <div class="actions" style="justify-content: center">
          <a class="btn primary" href="pages/home.html">الصفحة الرئيسية</a
          ><a class="btn outline" href="pages/about.html">اعرف المزيد عنا</a>
        </div>
      </section>
@endsection

