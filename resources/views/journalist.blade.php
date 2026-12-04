<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Редакция — NewsSite</title>@vite(['resources/css/app.css','resources/css/index.css','resources/js/app.js'])</head><body>
<x-header /><main class="content narrow"><span class="kicker">АВТОРСКИЙ КАБИНЕТ</span><h1>Создать новость</h1>@if(session('success'))<div class="notice">{{ session('success') }}</div>@endif
<form class="editor-form" action="{{ route('articles.store') }}" method="POST">@csrf
<label>Заголовок статьи<input type="text" name="title" value="{{ old('title') }}" maxlength="255" required></label>
<label>Текст статьи<textarea name="content" rows="10" required>{{ old('content') }}</textarea></label>
<label>Категория<select name="category_id" required>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></label>
<button class="primary-button" type="submit">Отправить на проверку</button></form>
<p class="hint">Новая статья появится на главной странице после публикации администратором.</p></main><x-footer /></body></html>
