@extends('layouts.carehub')

@section('title', 'مقارنة مقدمي الخدمات | CareHub')

@section('content')
<div class="page-title"><span class="eyebrow">اختيار واعٍ</span><h1>مقارنة مقدمي الخدمات</h1><p>قارن المؤهل والخبرة والتقييم والسعر والتوافر في مكان واحد.</p></div><div id="compareView" class="panel">
@if(count($providers))
<div class="ch-table-scroll"><table class="table">
<thead><tr><th>مقدم الخدمة</th><th>الخدمة</th><th>المؤهل</th><th>الخبرة</th><th>التقييم</th><th>السعر</th><th>المنطقة</th><th>التوافر</th></tr></thead>
<tbody>
@foreach($providers as $p)
<tr>
<td>{{ $p['name'] }}</td>
<td>{{ $p['service_name'] }}</td>
<td>{{ $p['qualification'] }}</td>
<td>{{ $p['experience'] }} سنوات</td>
<td>{{ $p['rating'] ? '★ '.$p['rating'].' ('.$p['reviews'].')' : 'بدون تقييم' }}</td>
<td>{{ $p['price'] ? $p['price'].' جنيه '.$p['unit'] : 'عند الطلب' }}</td>
<td>{{ $p['area'] }}</td>
<td><span class="{{ $p['available'] ? 'status' : 'tag-red' }}">{{ $p['available'] ? 'متاح' : 'غير متاح' }}</span></td>
</tr>
@endforeach
</tbody></table></div>
@else
<p class="muted">اختر مقدم خدمة من صفحة <a href="{{ url('/pages/providers') }}" style="color:var(--red);font-weight:800">مقدمو الخدمات</a> لإضافته إلى المقارنة.</p>
@endif
</div>
@endsection
