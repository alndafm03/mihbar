@extends('layouts.app')

@section('title', $article->title)

@section('content')
@push('head')
<meta property="og:image" content="{{ $article->coverUrl('share') }}">
<meta property="og:title" content="{{ $article->title }} | محبر">
<meta property="og:description" content="{{ $article->intro ?: $article->excerpt() }}">
@endpush
<article>
    <div class="narrow">
        <span class="mark">{{ $article->section ?: 'منوّعات' }}</span>
        <h1>{{ $article->title }}</h1>
        @if($article->intro)<p class="intro">{{ $article->intro }}</p>@endif
        <div class="row byline">
            <a href="{{ route('profile.show',$article->user) }}">{{ $article->user->name }}</a>
            <span class="meta">{{ $article->digits($article->created_at->format('Y/m/d')) }} · {{ $article->duration() }}</span>
            <button class="push row" id="save" data-id="{{ $article->id }}" data-image="{{ $article->coverUrl('card') }}" aria-pressed="false"><x-icon name="saved"/><span>حفظ</span></button>
        </div>
    </div>
    <figure>
        <img src="{{ $article->coverUrl() }}" alt="{{ $article->uploadedCover() ? $article->title : $article::COVERS[$article->artwork()] }}">
        @unless($article->uploadedCover())
        <figcaption class="meta">{{ $article::COVERS[$article->artwork()] }} · رسم محبر</figcaption>
        @endunless
    </figure>
    <div class="narrow">
        <div class="reading">
            @foreach(preg_split('/\R\h*\R/u',trim($article->content)) as $paragraph)
                @if(str_starts_with($paragraph,'> '))
                    <blockquote>{{ substr($paragraph,2) }}</blockquote>
                @elseif(str_starts_with($paragraph,'## '))
                    <h2>{{ substr($paragraph,3) }}</h2>
                @else
                    <p>{{ $paragraph }}</p>
                @endif
            @endforeach
        </div>
        <div class="row archive mb-6">
            <div><a href="{{ route('profile.show',$article->user) }}">{{ $article->user->name }}</a>
            <p class="meta">{{ $article->user->bio }}</p></div>
            @if(auth()->user()?->isAdmin())
                <form action="{{ route('articles.feature',$article) }}" method="POST">
                    @csrf
                    <button>{{ $article->featured_at ? 'إلغاء اختيار المحرّر' : 'اختيار للصفحة الرئيسية' }}</button>
                </form>
            @endif
            @auth
                @if(auth()->id() !== $article->user_id)
                    <form action="{{ route('follow.toggle', $article->user) }}" method="POST">
                        @csrf
                        <button class="text-sm px-4 py-1.5 rounded-full border {{ auth()->user()->isFollowing($article->user) ? 'surface  meta' : 'primary  ' }}">
                            {{ auth()->user()->isFollowing($article->user) ? 'إلغاء المتابعة' : 'متابعة' }}
                        </button>
                    </form>
                @endif
            @endauth
        </div>

        <div class="flex items-center justify-between pt-4 border-t">
            <div class="flex items-center gap-3">
                @auth
                    <form action="{{ route('reactions.toggle', $article) }}" method="POST">
                        @csrf
                        <button class="flex items-center gap-1 px-4 py-1.5 rounded-full border text-sm {{ $article->isReactedBy(auth()->user()) ? 'surface  clay' : ' meta' }}">
                            إعجاب {{ $article->reactions_count }}
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="flex items-center gap-1 px-4 py-1.5 rounded-full border  text-sm meta">
                        إعجاب {{ $article->reactions_count }}
                    </a>
                @endauth
                <span class="text-sm meta">تعليقات {{ $article->comments->count() }}</span>
            </div>

            <div class="flex items-center gap-3 text-sm">
                @auth
                    @if(auth()->id() === $article->user_id)
                        <a href="{{ route('articles.edit', $article) }}" class="clay">تعديل</a>
                        <form action="{{ route('articles.destroy', $article) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف المقال؟')">
                            @csrf @method('DELETE')
                            <button class="clay">حذف</button>
                        </form>
                    @else
                        <details class="relative">
                            <summary class="cursor-pointer meta list-none">إبلاغ</summary>
                            <div class="absolute left-0 mt-2 surface border rounded-lg shadow-lg p-4 w-64 z-10">
                                <form action="{{ route('reports.store', $article) }}" method="POST">
                                    @csrf
                                    <p class="font-bold mb-2">سبب البلاغ:</p>
                                    @foreach(\App\Models\Report::REASONS as $key => $label)
                                        <label class="flex items-center gap-2 mb-1 meta">
                                            <input type="radio" name="reason" value="{{ $key }}" required> {{ $label }}
                                        </label>
                                    @endforeach
                                    <button class="mt-2 w-full primary  rounded-lg py-1.5">إرسال البلاغ</button>
                                </form>
                            </div>
                        </details>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</article>

    <section class="narrow mt-8">
        <h2 class="font-bold text-lg mb-4">التعليقات ({{ $article->comments->count() }})</h2>

        @auth
            <form action="{{ route('comments.store', $article) }}" method="POST" class="mb-6">
                @csrf
                <textarea name="content" rows="3" required placeholder="أضف تعليقك..."
                          class="w-full rounded-lg  text-sm  "></textarea>
                <button class="mt-2 primary  px-5 py-1.5 rounded-full text-sm">إرسال</button>
            </form>
        @else
            <p class="text-sm meta mb-6"><a href="{{ route('login') }}" class="clay">سجّل الدخول</a> لإضافة تعليق.</p>
        @endauth

        <div class="space-y-4">
            @forelse ($article->comments as $comment)
                <div class="surface border rounded-lg p-4">
                    <div class="flex items-center justify-between mb-1">
                        <span class="font-bold text-sm">{{ $comment->user->name }}</span>
                        <span class="text-xs meta">{{ $article->digits($comment->created_at->locale('ar')->diffForHumans()) }}</span>
                    </div>
                    <p class="text-sm meta">{{ $comment->content }}</p>

                    @auth
                        @if(auth()->id() === $comment->user_id || auth()->user()->isAdmin())
                            <form action="{{ route('comments.destroy', $comment) }}" method="POST" class="mt-2" onsubmit="return confirm('حذف التعليق؟')">
                                @csrf @method('DELETE')
                                <button class="text-xs clay">حذف</button>
                            </form>
                        @endif
                    @endauth
                </div>
            @empty
                <p class="text-sm meta">لا توجد تعليقات بعد. كن أول من يعلّق.</p>
            @endforelse
        </div>
    </section>
@if($related->isNotEmpty())
<section class="block-section">
    <h2>قد يهمّك أيضًا</h2>
    <div class="cards pair">@foreach($related as $item)<x-article-card :article="$item"/>@endforeach</div>
</section>
@endif
@endsection
