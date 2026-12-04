<header class="site-header">
    <a class="brand" href="{{ route('home') }}">NEWS<span>SITE</span></a>
    <nav>
        <a href="{{ route('home') }}">Главная</a>
        <a href="{{ route('categories') }}">Категории</a>
        @auth
            @if(in_array(auth()->user()->role?->name, ['journalist', 'admin']))
                <a href="{{ route('journalist') }}">Журналист</a>
            @endif
            @if(auth()->user()->role?->name === 'admin')
                <a href="{{ route('admin.index') }}">Админ-панель</a>
            @endif
        @endauth
    </nav>
    <div class="account">
        @auth
            <span>{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST">@csrf<button class="nav-button">Выйти</button></form>
        @else
            <a href="{{ route('login') }}">Войти</a>
            <a class="nav-cta" href="{{ route('register') }}">Регистрация</a>
        @endauth
    </div>
</header>
