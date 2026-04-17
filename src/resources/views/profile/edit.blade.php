@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="css/profile/edit.css">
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
<div class="profile-edit_form">
    <h2 class="profile-edit__heading content__heading">プロフィール設定</h2>

    <div class="profile-edit__inner">

        <form action="/mypage/profile" enctype="multipart/form-data" method="post">
        @csrf

            <div class="profile-edit__icon">
            @if ($user->profile_image)
                <img src="" class="profile-icon__img">
            @else
                <div class="profile-icon__default"></div>
            @endif
            </div>

            <div class="profile-icon__select">
                <input class="profile-icon__input" type="file" name="profile_image" id="profile_image" hidden>
                <label class="profile-icon__label" for="profile_image">
                画像を選択する
                </label>
            </div>

            <div class="profile-edit__group">
                <label class="profile-edit__label" for="user-name">ユーザー名</label>
                <!--ユーザーテーブルからユーザー名取り出す　会員登録時のユーザー名を引き継いで以下登録していく  -->
                <input type="name" name="name" id="user-name">
            </div>

            <div class="profile-edit__group">
                <label class="profile-edit__label" for="postal-code">郵便番号</label>
                <input type="text" name="postal-code" id="postal-code" value="{{ old('postal-code') }}">
                <p class="register-form__error-message">
                    @error('postal-code')
                    {{ $message }}
                    @enderror
                </p>
            </div>

            <div class="profile-edit__group">
                <label class="profile-edit__label"  for="address">住所</label>
                <input class="profile-edit__input"  type="text" name="address" id="address" value="{{ old('address') }}">
                <p class="register-form__error-message">
                    @error('address')
                    {{ $message }}
                    @enderror
                </p>
            </div>

            <div class="profile-edit__group">
                <label class="profile-edit__label" for="building">建物名</label>
                <input class="profile-edit__input"  type="text" name="building" id="building" value="{{ old('building') }}">
            </div>

            <input class="profile-edit__btn" type="submit" value="更新する">
        </form>
    </div>
</div>
@endsection