@extends('layouts.app')
@section('title','لكلّ فضولٍ صفحة')
@section('content')
@if($lead)
<section class="lead">
 <div>
    <div class="mark">{{ $lead->featured_at ? 'اختيار المحرّر' : 'أحدث مقال' }} · {{ $lead->section ?: 'منوّعات' }}</div>
    <h1><a href="{{ route('articles.show',$lead) }}">{{ $lead->title }}</a></h1>
    <p>{{ $lead->intro ?: $lead->excerpt(155) }}</p>
    <div class="row"><a class="primary" href="{{ route('articles.show',$lead) }}">اقرأ المقال <x-icon name="arrow"/></a><span class="meta">{{ $lead->duration() }}</span></div>
 </div>
 <img fetchpriority="high" src="{{ $lead->coverUrl() }}" alt="">
</section>
@if($articles->isNotEmpty())
<section class="block-section">
 <div class="row"><h2>أحدث المقالات</h2><a class="push" href="{{ route('articles.index') }}">كل المقالات ←</a></div>
 <div class="cards">@foreach($articles as $article)<x-article-card :article="$article"/>@endforeach</div>
</section>
@endif
<section class="block-section archive">
 <div class="row"><h2>من الأرشيف</h2><a class="push" href="{{ route('articles.index',['archive'=>1]) }}">تصفّح الأرشيف ←</a></div>
 @foreach($archive as $item)
 <a class="row entry" href="{{ route('articles.show',$item) }}">{{ $item->title }} <span class="meta push">{{ $item->user->name }}</span></a>
 @endforeach
</section>
@else
<section class="lead"><div><h1>لكلّ فضولٍ صفحة.</h1><p>لم تُنشر مقالات بعد.</p><a class="primary" href="{{ route(auth()->check()?'articles.create':'register') }}">اكتب أول مقال</a></div><img src="{{ asset('mihbar/book.webp') }}" alt=""></section>
@endif
@endsection
