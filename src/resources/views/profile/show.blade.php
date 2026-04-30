@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/profile/show.css') }}">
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

@section('content')
<div class="profile-show">

    <div class="profile-show__profile">
        @if ($user->profile_image)
        <img class="profile-show__image" src="{{ asset('storage/' . $user->profile_image) }}" alt="{{ $user->name }}">
        @else
        <div class="profile-show__image profile-show__image--default"></div>
        @endif
        
        <h2 class="profile-show__name">{{ $user->name }}</h2>

        <a class="profile-show__edit" href="{{ route('profile.edit') }}">プロフィールを編集</a>
    </div>

    <div class="profile-show__tab">
        <a class="profile-show__tab-link {{ $tab ==='sell' ? 'active' : '' }}"  href="{{ route('profile.show', ['tab' => 'sell']) }}">
            出品した商品
        </a>
        <a  class="profile-show__tab-link {{ $tab === 'buy' ? 'active' : '' }}" href="{{ route('profile.show', ['tab' => 'buy']) }}">
            購入した商品
        </a>
    </div>

    <div class="items-list">
        @foreach ($items as $item)
        <div class="item-card">
            <a href="{{ route('items.show', $item->id) }}">
                <div class="item-card__image-wrapper">
                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">

                    @if ($tab === 'sell' && $item->is_sold)
                    <span class="item-card__sold">SOLD</span>
                    @endif
                </div>

                <p>{{ $item->name }}</p>
            </a>
        </div>
        @endforeach
    </div>
</div>
@endsection