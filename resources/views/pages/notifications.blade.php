@extends('layouts.carehub')

@section('title', 'الإشعارات | CareHub')

@section('content')
<div class="page-title"><h1>الإشعارات</h1><p>تابع تحديثات الطلبات والمواعيد والشكاوى.</p></div><div id="notificationList" class="panel">
@forelse($notifications as $n)
<div style="padding:12px 0;border-bottom:1px solid var(--line)">
<b>{{ $n->title }}</b>
<small class="muted" style="margin-inline-start:8px">{{ ch_date($n->created_at, 'Y-m-d H:i') }}</small>
<p class="muted" style="margin:6px 0 0">{{ $n->body }}</p>
</div>
@empty
<p class="muted">لا توجد إشعارات حتى الآن.</p>
@endforelse
</div>
@endsection
