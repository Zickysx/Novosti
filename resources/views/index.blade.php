<!DOCTYPE html>
<html lang="ru"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>NewsSite — Новости технологий</title>
@vite(['resources/css/app.css', 'resources/css/index.css', 'resources/js/app.js'])
</head><body>
<x-header />
@if(session('success'))<div class="notice">{{ session('success') }}</div>@endif
@if($errors->any())<div class="notice error">{{ $errors->first() }}</div>@endif
<section class="hero"><div class="hero-copy"><span class="kicker">ТЕХНОЛОГИИ • ИННОВАЦИИ • БУДУЩЕЕ</span><h1>Будь на шаг<br><em>впереди.</em></h1><p>Главные события цифрового мира, новые идеи и технологии, которые меняют нашу жизнь.</p><a class="primary-button" href="#articles">Читать новости ↓</a></div><div class="hero-visual"><div class="visual-circle"></div><div class="visual-card"><small>NEWS / DAILY</small><strong>Будущее<br>начинается<br>сегодня.</strong><span>Твой источник знаний</span></div></div></section>
<main class="content" id="articles"><div class="section-title"><div><span class="kicker">САМОЕ ВАЖНОЕ</span><h2>Последние новости</h2></div><a href="{{ route('categories') }}">Все категории →</a></div>
<div class="article-grid">
@forelse($articles as $article)
<article class="article-card"><div class="article-top"><span class="tag">{{ $article->category->name ?? 'Новости' }}</span><span>{{ $article->created_at->format('d.m.Y') }}</span></div><h3>{{ $article->title }}</h3><p>{{ \Illuminate\Support\Str::limit($article->content, 220) }}</p><div class="article-bottom"><span>Автор: {{ $article->user->name ?? 'Редакция' }}</span>
@if(auth()->check() && (auth()->user()->role?->name === 'admin' || (auth()->user()->role?->name === 'journalist' && auth()->id() === $article->user_id)))
<form action="{{ route('articles.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Удалить статью?')">@csrf @method('DELETE')<button class="delete-button">Удалить</button></form>
@endif</div></article>
@empty<div class="empty-state">Пока нет опубликованных статей. Загляните позже!</div>@endforelse
</div><div class="pagination">{{ $articles->links() }}</div></main>
<x-footer />
</body></html>
