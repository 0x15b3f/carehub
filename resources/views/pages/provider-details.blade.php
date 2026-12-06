@extends('layouts.carehub')

@section('title', 'ملف مقدم الخدمة | CareHub')

@section('content')
<div class="page-title"><span class="eyebrow">الملف المهني</span><h1>الملف الشخصي لمقدم الخدمة</h1><p>كل ما تحتاج معرفته لاتخاذ قرار مناسب.</p></div><div id="providerProfile" class="panel">
@if($provider)
<div class="profile-card">
@if($provider['photo_url'])
<img class="person-photo" src="{{ $provider['photo_url'] }}" alt="صورة {{ $provider['name'] }}">
@else
<div class="person-photo" aria-label="لا توجد صورة مرفوعة" style="display:grid;place-items:center;background:#eaf1f8;color:#36536d;font-size:32px">♙</div>
@endif
<div>
<h2 style="margin:0">{{ $provider['name'] }}</h2>
<p class="muted">{{ $provider['service_name'] }} · {{ $provider['service_category'] }}</p>
<span class="verify">✓ معتمد</span>
<span class="{{ $provider['available'] ? 'verify' : 'tag-red' }}">{{ $provider['available'] ? 'متاح للحجز' : 'غير متاح حاليًا' }}</span>
</div>
</div>
<div class="grid grid-2" style="margin-top:18px">
<div class="panel">
<h3>بيانات مهنية</h3>
<p class="muted">المؤهل: {{ $provider['qualification'] ?: 'غير محدد' }}</p>
<p class="muted">الجامعة / جهة الدراسة: {{ $provider['university'] ?: 'غير محدد' }}</p>
<p class="muted">سنوات الخبرة: {{ $provider['experience'] }}</p>
<p class="muted">الشهادات والدورات: {{ $provider['certificates'] ?: 'غير مضافة' }}</p>
<p class="muted">نبذة: {{ $provider['bio'] ?: 'لا توجد نبذة' }}</p>
</div>
<div class="panel">
<h3>التواصل والموقع</h3>
<p class="muted">الهاتف: {{ $provider['phone'] }}</p>
<p class="muted">البريد الإلكتروني: {{ $provider['email'] }}</p>
<p class="muted">المحافظة: {{ $provider['governorate'] }}</p>
<p class="muted">المنطقة: {{ $provider['area'] ?: 'غير محددة' }}</p>
<div class="price">{{ $provider['price'] ? $provider['price'].' جنيه '.$provider['unit'] : 'السعر يُحدد عند الطلب' }}</div>
<p class="muted">التقييم: {{ $provider['rating'] ? '★ '.$provider['rating'].' من '.$provider['reviews'].' تقييم' : 'لا توجد تقييمات بعد' }}</p>
</div>
</div>
@else
<p class="muted">لم يتم العثور على ملف مقدم الخدمة المطلوب.</p>
@endif
</div>
@endsection
