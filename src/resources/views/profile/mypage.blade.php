@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="css/profile/mypage.css">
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
            <form action="/logout" method="post">
            @csrf
                <input type="submit" value="ログアウト">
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

@section
<div class-""></div>