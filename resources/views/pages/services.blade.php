@extends('layouts.carehub')

@section('title', 'الخدمات | CareHub')

@section('content')
<div class="page-title"><span class="eyebrow">اكتشف CareHub</span><h1>كل الخدمات</h1><p>اختر من مجموعة متنوعة من الخدمات المنزلية والشخصية.</p></div><div class="toolbar"><input id="serviceSearch" class="searchbox" placeholder="ابحث عن خدمة..."/></div><div class="grid grid4">
<a class="card service-card" href="service-details.html?service=0"><div class="service-icon">♧</div><h3>رعاية كبار السن</h3><p>رعاية ومرافقة يومية داخل المنزل وفق احتياجات المريض والأسرة.</p><span class="muted">التفاصيل ←</span></a>
<a class="card service-card" href="service-details.html?service=1"><div class="service-icon">♥</div><h3>مرافق ورعاية منزلية</h3><p>مساعدة في الأنشطة اليومية ومتابعة احتياجات المستفيد.</p><span class="muted">التفاصيل ←</span></a>
<a class="card service-card" href="lab-booking.html"><div class="service-icon">✚</div><h3>سحب عينات وتحاليل منزلية</h3><p>تنسيق حجز سحب العينات مع المعمل الطبي.</p><span class="muted">حجز تحليل ←</span></a>
<a class="card service-card" href="customer-pharmacy-orders.html"><div class="service-icon">＋</div><h3>طلب الأدوية والتوصيل</h3><p>إرسال طلب الدواء ومتابعة مراجعته وتجهيزه وتوصيله.</p><span class="muted">طلب دواء ←</span></a>
</div>
@endsection
