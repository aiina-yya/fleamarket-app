@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/items/index.css') }}">
@endsection

@section('search')
<form class="header-heading__search-form" action="/search" method="get">
    @csrf
    <input class="header-heading__search-input" type="text" name="keyword" placeholder="なにをお探しですか？">
</form>
@endsection

@section('nav')
<nav class="header-heading__nav">
    <ul class="header-heading__nav-list">
        <li class="header-heading__nav-content">
            <form action="/login" method="post">
                @csrf
                <input type="submit" value="ログイン">
            </form>
        </li>
        <li class="header-heading__nav-content">
            <a href="/mypage">マイページ</a>
        </li>
        <li class="header-heading__nav-content">
            <a class="header-heading__nav-sell" href="/sell">出品</a>
        </li>
    </ul>
</nav>
@endsection

@section('content')
<div class="items-tab">
    <a class="items-tab__link active" href="/">おすすめ</a>
    <a class="items-tab__link"  href="/mylist">マイリスト</a>
</div>
<div class="items-list">
    @foreach ($items as $item)
    <div class="item-card">
        <a href="/item/{{ $item->id }}">
            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">
            <p>{{ $item->name }}</p>
        </a>
    </div>
    @endforeach
</div>
@endsection('content')

