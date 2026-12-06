@extends('layouts.carehub')

@section('title', 'المفضلة | CareHub')

@section('content')
<div class="page-title"><h1>مقدمو الخدمات المفضلون</h1><p>احتفظ بالأشخاص الذين تفضل التعامل معهم.</p></div><div id="favoriteCards" class="grid grid3">
@forelse($providers as $p)
<article class="card provider-card">
@if($p['photo_url'])
<img class="person-photo" src="{{ $p['photo_url'] }}" alt="صورة {{ $p['name'] }}">
@else
<div class="person-photo" aria-label="لا توجد صورة مرفوعة" style="display:grid;place-items:center;background:#eaf1f8;color:#36536d;font-size:28px">♙</div>
@endif
<div style="padding:14px">
<div class="price-row"><h3>{{ $p['name'] }}</h3><span class="verify">✓ معتمد</span></div>
<p class="muted">{{ $p['qualification'] }} · {{ $p['area'] }}</p>
<div class="price">{{ $p['price'] ? $p['price'].' جنيه '.$p['unit'] : 'السعر عند الطلب' }}</div>
<a class="btn outline" style="margin-top:12px" href="{{ url('/pages/provider-details?id='.$p['id']) }}">الملف المهني</a>
</div>
</article>
@empty
<p class="muted">لا يوجد مقدمو خدمات في المفضلة حتى الآن.</p>
@endforelse
</div>
@endsection
