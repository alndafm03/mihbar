@props(['article'])
<a class="story" href="{{ route('articles.show',$article) }}">
 <img loading="lazy" src="{{ $article->coverUrl('card') }}" alt="">
 <span class="category">{{ $article->section ?: 'منوّعات' }}</span>
 <h3>{{ $article->title }}</h3>
 <span class="meta">{{ $article->user->name }} · {{ $article->digits($article->created_at->format('Y/m/d')) }} · {{ $article->duration() }}</span>
</a>
