<header class="header">
    <div class="header__inner">
        <a href="{{ route('items.index') }}">
            <h1 class="header-heading">
                <img class="header-heading__img" src="{{ asset('storage/images/COACHTECHヘッダーロゴ.png') }}" alt="タイトル">
            </h1>
        </a>

        @unless (Request::is('login') || Request::is('register') || Request::is('email/verify') || Request::is('email/verify/*'))
        <div class="header-heading__search">
            <form class="header-heading__search-form" action="{{ route('items.index') }}" method="get">

            @if (request('tab') === 'mylist')
            <input type="hidden" name="tab" value="mylist">
            @endif

                <input class="header-heading__search-input" type="text" name="keyword" value="{{ request('keyword') }}"
                placeholder="なにをお探しですか？">
            </form>
        </div>

        <nav class="header-heading__nav">
            <ul class="header-heading__nav-list">

                <li class="header-heading__nav-content">
                    @auth
                    <form action="/logout" method="post">
                        @csrf
                        <input type="submit" value="ログアウト">
                    </form>
                    @else
                    <a href="/login">ログイン</a>
                    @endauth
                </li>

                <li class="header-heading__nav-content">
                    <a href="/mypage">マイページ</a>
                </li>

                <li class="header-heading__nav-content">
                    <a class="header-heading__nav-sell" href="/sell">出品</a>
                </li>
            </ul>
        </nav>
        @endunless
    </div>
</header>
