@extends('layouts.carehub')

@section('title', 'الأعمال السابقة | CareHub')

@section('content')
<div class="page-title"><span class="eyebrow">{{ $portfolio['eyebrow'] }}</span><h1>{{ $portfolio['title'] }}</h1><p>{{ $portfolio['intro'] }}</p></div>
<div class="notice">هذه أمثلة توضيحية لشكل عرض الأعمال والمدد، وليست سجلًا لأعمال منفّذة.</div>
<div class="panel">
<h2>الخدمات التي نوثّقها</h2><p class="muted">هذه أنواع الحالات التي تظهر في البطاقات أدناه.</p>
<div class="actions">
@foreach($portfolio['categories'] as $category)
<span class="tag">{{ $category }}</span>
@endforeach
</div>
</div>
<div class="portfolio-grid">
@foreach($portfolio['projects'] as $project)
<article class="card">
<span class="tag">{{ $project['category'] }}</span>
<h3>{{ $project['title'] }}</h3>
<div class="portfolio-case-meta"><span class="muted">{{ $project['city'] }}</span><span class="tag portfolio-duration">المدة: <b>{{ $project['duration'] }}</b></span></div>
<p><strong>وصف العمل:</strong> {{ $project['summary'] }}</p>
<ul>
@foreach($project['tasks'] as $task)
<li>{{ $task }}</li>
@endforeach
</ul>
<p class="muted">النتيجة: {{ $project['result'] }}</p>
</article>
@endforeach
</div>
<div class="panel" style="margin-top:22px">
<h2>عندك حالة مشابهة؟</h2>
<p class="muted">استعرض الخدمات، وحدد تفاصيل حالتك، وتابع الطلب من حسابك خطوة بخطوة.</p>
<div class="actions">
<a class="btn primary" href="services.html">استعراض الخدمات</a>
<a class="btn outline" href="contact.html">تواصل معنا</a>
</div>
</div>
@endsection
