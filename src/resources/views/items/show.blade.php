@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/items/show.css') }}">
@endsection

@section('content')
<div class="item-show">
    <div class="item-show__image">
        <img src="{{ asset('storage/' .$item->image) }}" alt="{{ $item->name }}">
    </div>

    <div class="item-show__content">
        <h2 class="item-show__name">{{ $item->name }}</h2>

        @if($item->brand)
        <p class="item-show__brand">{{ $item->brand }}</p>
        @endif

        <p class="item-show__price">
            ¥{{ number_format($item->price) }}
        <span>（税込）</span>
        </p>

        <div class="item-show__actions">
            @auth
            <form class="item-show__favorite-form"  action="{{ route('favorite.store', $item->id) }}" method="post">
                @csrf
                <button type="submit" class="item-show__favorite-btn">
                    @if($item->favorites->contains('id', auth()->id()))
                    <img class="item-show__favorite-icon" src="{{ asset('storage/images/ハートロゴ_ピンク.png') }}" alt="いいね済み" >
                    @else
                    <img class="item-show__favorite-icon" src="{{ asset('storage/images/ハートロゴ_デフォルト.png') }}" alt="未いいね">
                    @endif
                    <span>{{ $item->favorites_count }}</span>
                </button>
            </form>
            @else
            <a class="item-show__favorite-back" href="{{ route('login') }}">
                <img class="item-show__favorite-icon" src="{{ asset('storage/images/ハートロゴ_デフォルト.png') }}" alt="いいね">
                <span>{{ $item->favorites_count }}</span>
            </a>
            @endauth

            <div class="item-show__comments-count">
                <img class="item-show__comment-icon"  src="{{ asset('storage/images/ふきだしロゴ.png') }}" alt="コメント">
                <span>{{ $item->comments_count }}</span>
            </div>
        </div>

        @if(!$item->is_sold)
        <a class="item-show__purchase-link" href="{{ route('purchase.create', $item->id) }}">購入手続きへ</a>
        @else
        <p class="item-show_is-sold">売切れました</p>
        @endif

        <div class="item-show__section">
            <h3>商品説明</h3>
            <p class="item-show__description">{{ $item->description }}</p>
        </div>

        <div class="item-show__section">
            <h3>商品の情報</h3>

            <p>
                <strong>カテゴリー </strong>
                @foreach($item->categories as $category)
                <span class="item-show__category-tag">{{ $category->name }}</span>
                @endforeach
            </p>

            <p>
                <strong>商品の状態 </strong>
                {{ $item->condition }}
            </p>
        </div>

        <div class="item-show__section">

            <h3 class="item-show__section-comment">コメント ({{ $item->comments_count }})</h3>


            @foreach($item->comments as $comment)
            <div class="item-show__comment">

                <div class="item-show__comment-heading">
                    @if($comment->user  && $comment->user->profile_image)
                        <img class="item-show__comment-image" src="{{ asset('storage/' . $comment->user->profile_image) }}" alt="{{ $comment->user->name }}">
                    @else
                        <div class="item-show__comment-image--default"></div>
                    @endif

                    <p class="item-show__comment-user">{{ $comment->user->name }}</p>
                </div>
                    <div class="item-show__comment-content">{{ $comment->content }}
                    </div>
            </div>
            @endforeach

                <div class="item-show__section">
                    <h3>商品へのコメント</h3>

                    @if(auth()->check())
                        <form class="item-show__comment-form" action="{{ route('comments.store', $item->id) }}" method="post">
                        @csrf
                        <textarea class="item-show__textarea" name="content"></textarea>
                        <button class="item-show__comment-btn" type="submit">コメントを送信する</button>
                        </form>
                    @else
                        <textarea class="item-show__textarea" name="content"></textarea>
                        <a class="item-show__comment-btn" href="{{ route('login') }}" >コメントを送信する</a>
                    @endif
                </div>
        </div>
    </div>
</div>
@endsection