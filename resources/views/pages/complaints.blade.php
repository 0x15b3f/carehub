@extends('layouts.carehub')

@section('title', 'الشكاوى | CareHub')

@section('content')
<div class="page-title"><h1>الشكاوى والدعم</h1><p>يمكنك تسجيل شكوى مرتبطة بطلب ومتابعة معالجتها.</p></div><div class="grid grid-2"><form class="panel" data-readonly><h2>تقديم شكوى</h2><div class="field"><label>رقم الطلب</label><input name="orderId" required placeholder="CH-1001"></div><div class="field"><label>نوع الشكوى</label><select name="type"><option>جودة الخدمة</option><option>عدم الالتزام بالموعد</option><option>السلوك والتعامل</option><option>مشكلة في السعر</option><option>أخرى</option></select></div><div class="field"><label>تفاصيل الشكوى</label><textarea name="details" rows="5" required></textarea></div><button class="btn primary">إرسال الشكوى</button></form><section class="panel"><h2>شكاوى</h2><div id="complaintList">
@if($complaints->isEmpty())
<p class="muted">لا توجد شكاوى مسجلة.</p>
@else
<div class="ch-table-scroll"><table class="table"><thead><tr><th>رقم الشكوى</th><th>النوع</th><th>الحالة</th><th>رد الإدارة</th><th>التاريخ</th></tr></thead><tbody>
@foreach($complaints as $c)
<tr>
<td>{{ $c->complaint_code }}</td>
<td>{{ $c->complaint_type }}</td>
<td><span class="status">{{ $c->status }}</span></td>
<td>{{ $c->response ?: 'قيد المتابعة' }}</td>
<td>{{ ch_date($c->created_at, 'Y-m-d') }}</td>
</tr>
@endforeach
</tbody></table></div>
@endif
</div></section></div>
@endsection
