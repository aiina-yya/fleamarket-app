<header class="header">
    <div class="header__inner">
        <h1 class="header-heading">
            <img class="header-heading__img" src="{{ asset('storage/images/COACHTECHヘッダーロゴ.png') }}" alt="タイトル">
        </h1>
        <div class="header-heading__search">
        @yield('search')
        </div>

        <div class="header-heading__nav">
        @yield('nav')
        </div>
    </div>
</header>
