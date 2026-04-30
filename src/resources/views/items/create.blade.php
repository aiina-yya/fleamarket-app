@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/items/create.css') }}">
@endsection

@section('search')
<form class="header-heading__search-form" action="/search" method="get">
    @csrf
    <input class="header-heading__search-input"  type="text" name="keyword" placeholder="なにをお探しですか？">
</form>
@endsection

@section('content')
<div class="items-create__form">
    <h2 class="items-create__heading content__heading">商品の出品</h2>

    <div class="items-create__inner">


        <form action="/" enctype="multipart/form-data" method="post" novalidate>
        @csrf

            <h3 class="items-create__subheading">商品画像</h3>

            <div class="items-create__image-box">
                <label class="items-create__image-label">
                画像を選択する
                <input class="items-create__image-input" type="file" name="image">
                </label>
            </div>

            <h3 class="items-create__section-title">商品の詳細</h3>

            <label class="items-create__section-label">カテゴリー</label>
            <div class="items-create__category-buttons">
                @foreach(['ファッション','家電','インテリア','レディース','メンズ','コスメ','本','ゲーム','スポーツ','キッチン','ハンドメイド','アクセサリー','おもちゃ','ベビー・キッズ'] as $category)
                    <label class="items-create__category-pill">
                        <input type="checkbox" name="categories[]" value="{{ $category }}" >
                        <span>{{ $category }}</span>
                    </label>
                @endforeach
            </div>

            <label class="items-create__section-label">商品の状態</label>
            <select class="items-create__select" name="condition">
                <option value="">選択してください</option>
                <option value="良好">良好</option>
                <option value="目立った傷なし">目立った傷や汚れなし</option>
                <option value="やや傷や汚れあり">やや傷や汚れあり</option>
                <option value="状態が悪い">状態が悪い</option>
            </select>

            <h3 class="items-create__section-title">商品名と説明</h3>

            <label class="items-create__section-label">商品名</label>
            <input class="items-create__input"type="text" name="name">

            <label class="items-create__section-label">ブランド名</label>
            <input class="items-create__input" type="text" name="brand">

            <label class="items-create__section-label">商品の説明</label>
            <textarea class="items-create__textarea" name="description"></textarea>

            <label class="items-create__section-label">販売価格</label>
            <div class="items-create__price-box">
                <span class="items-create__yen">¥</span>
                <input class="items-create__input" type="number" name="price">
            </div>

            <button class="items-create__submit-btn" type="submit">出品する</button>
        </form>
    </div>
</div>
@endsection
