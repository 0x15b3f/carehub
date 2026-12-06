@extends('layouts.carehub')

@section('title', 'مقدمو الخدمات | CareHub')

@section('content')
<div class="page-title"><span class="eyebrow">اختيار بثقة · الخطوة الثانية</span><h1>مقدمو الخدمات</h1><p>راجع بيانات التواصل والموقع والأسعار والتقييمات، ثم اختر مقدم الخدمة لإرسال طلبك.</p><div id="bookingDraftNotice" class="notice" hidden></div></div><div class="toolbar"><input id="providerQuery" class="searchbox" placeholder="ابحث بالاسم أو التخصص أو المنطقة"><button class="btn primary" onclick="filterProviders()">بحث</button></div><div class="filter-row"><select id="genderFilter" onchange="filterProviders()"><option value="">النوع: الكل</option><option>أنثى</option><option>ذكر</option></select><select id="qualificationFilter" onchange="filterProviders()"><option value="">المؤهل: الكل</option><option>بكالوريوس تمريض</option><option>دبلوم تمريض</option><option>مؤهل متوسط</option></select><select id="areaFilter" onchange="filterProviders()"><option value="">المنطقة: الكل</option><option>المنصورة</option><option>طلخا</option><option>القاهرة</option></select><select id="availabilityFilter" onchange="filterProviders()"><option value="">التوافر: الكل</option><option value="yes">متاح للحجز</option></select></div><div id="providerCards" class="grid grid3">
@forelse($providers as $p)
<article class="card provider-card" data-search="{{ $p['search'] }}" data-gender="{{ $p['gender_key'] }}" data-qualification="{{ $p['qualification'] }}" data-area="{{ $p['area'] }}" data-available="{{ $p['available'] ? 'yes' : 'no' }}">
@if($p['photo_url'])
<img class="person-photo" src="{{ $p['photo_url'] }}" alt="صورة {{ $p['name'] }}">
@else
<div class="person-photo" aria-label="لا توجد صورة مرفوعة" style="display:grid;place-items:center;background:#eaf1f8;color:#36536d;font-size:28px">♙</div>
@endif
<div style="padding:14px">
<div class="price-row"><h3>{{ $p['name'] }}</h3><span class="verify">✓ معتمد</span></div>
<p class="muted">{{ $p['gender'] }} · {{ $p['qualification'] }}</p>
<p class="muted">{{ $p['experience'] }} سنوات خبرة · {{ $p['area'] }}</p>
<p>{{ $p['rating'] ? '★ '.$p['rating'].' ('.$p['reviews'].' تقييم)' : 'لا توجد تقييمات بعد' }}</p>
<div class="price">{{ $p['price'] ? $p['price'].' جنيه '.$p['unit'] : 'يتم تأكيد السعر قبل قبول الطلب' }}</div>
<span class="{{ $p['available'] ? 'verify' : 'tag-red' }}">{{ $p['available'] ? 'متاح للحجز' : 'غير متاح حاليًا' }}</span>
<div class="price-row" style="margin-top:12px">
<a class="btn outline" href="{{ url('/pages/provider-details?id='.$p['id']) }}">الملف المهني</a>
<a class="btn secondary" href="{{ url('/pages/compare?ids='.$p['id']) }}">⇄ للمقارنة</a>
</div>
</div>
</article>
@empty
<p class="muted">لا يوجد مقدمو خدمات معتمدون بعد. سيظهرون هنا بعد اعتماد الإدارة لحساباتهم.</p>
@endforelse
</div><div class="panel" style="margin-top:24px"><div class="section-head"><div><h2>قارن بين مقدمي الخدمات</h2><p class="muted">تنقل بين الأشخاص بالأسهم، وأضف حتى ثلاثة للمقارنة.</p></div><a class="btn outline" href="compare.html">فتح المقارنة</a></div><div id="compareCarousel" class="carousel-track" style="display:flex;gap:14px;overflow-x:auto;scroll-snap-type:x mandatory;padding-bottom:6px">
@foreach($carousel as $p)
<article class="card" style="flex:0 0 250px;scroll-snap-align:start">
<h3>{{ $p['name'] }}</h3>
<p class="muted">{{ $p['qualification'] }} · {{ $p['area'] }}</p>
<p>{{ $p['rating'] ? '★ '.$p['rating'] : 'بدون تقييم' }}</p>
<div class="price">{{ $p['price'] ? $p['price'].' جنيه '.$p['unit'] : 'السعر عند الطلب' }}</div>
<a class="btn outline" style="margin-top:10px" href="{{ url('/pages/compare?ids='.$p['id']) }}">أضف للمقارنة</a>
</article>
@endforeach
</div>
<div class="carousel-controls"><button class="btn outline" type="button" data-carousel-prev>→</button><button class="btn outline" type="button" data-carousel-next>←</button></div></div>
@endsection
