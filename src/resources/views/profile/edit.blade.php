@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/profile/edit.css') }}">
@endsection

@section('search')
<form class="header-heading__search-form" action="/search" method="get">
@csrf
    <input class="header-heading__search-input" type="text" name="keyword" placeholder="なにをお探しですか？">
</form>
@endsection

@section('content')
<div class="profile-edit__form">
    <h2 class="profile-edit__heading content__heading">プロフィール設定</h2>

    <div class="profile-edit__inner">

        <form action="/mypage/profile" enctype="multipart/form-data" method="post" novalidate>
        @csrf
            <div class="profile-edit__icon">
            @if ($user->profile_image)
                <img class="profile-edit__image" src="{{ asset('storage/' . $user->profile_image) }}" >
            @else
                <div class="profile-edit__image profile-edit__image--default"></div>
            @endif

            <div class="profile-edit__icon-select">
                <input class="profile-edit__icon-input" type="file" name="profile_image" id="profile_image" hidden>
                <label class="profile-edit__icon-label" for="profile_image">
                画像を選択する
                </label>
            </div>
            </div>

            <div class="profile-edit__group">
                <label class="profile-edit__label" for="user-name">ユーザー名</label>
                <input class="profile-edit__input" type="text" name="name" id="user-name" value="{{ old('name', $user->name) }}">
            </div>

            <div class="profile-edit__group">
                <label class="profile-edit__label" for="post_code">郵便番号</label>
                <input class="profile-edit__input" type="text" name="post_code" id="post_code" value="{{ old('post_code') }}">
                <p class="register-form__error-message">
                    @error('post_code')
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