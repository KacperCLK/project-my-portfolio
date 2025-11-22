<header class="header">
    <a href="{{ route('portfolio') }}" class="link link--inline {{ Route::currentRouteName() === 'portfolio' ? 'active' : '' }}">About me</a>
    <a href="{{ route('works') }}" class="link link--inline {{ Route::currentRouteName() === 'works' ? 'active' : '' }}">My works</a>
    <a href="{{ route('blog') }}" class="link link--inline {{ Route::currentRouteName() === 'blog' ? 'active' : '' }}">Blog</a>
</header>