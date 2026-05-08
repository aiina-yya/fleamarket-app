@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/items/index.css') }}">
@endsection

@section('content')
<div class="items-tab">
    <a class="items-tab__link {{ $tab === 'recommend' ? 'active' : '' }}" href="{{ route('items.index') }}">おすすめ</a>
    <a class="items-tab__link {{ $tab === 'mylist' ? 'active' : '' }}" href="{{ route('items.index', ['tab' => 'mylist']) }}">マイリスト</a>
</div>
<div class="items-list">
    @foreach ($items as $item)
    <div class="item-card">
        <div class="item-card__image-wrapper">

        @if(!$item->is_sold)
            <a href="{{ route('items.show', $item->id) }}">
        @endif
            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">

        @if(!$item->is_sold)
            </a>
        @endif

        @if($item->is_sold)
        <span class="sold-label">SOLD</span>
        @endif

        </div>

        <p>{{ $item->name }}</p>

    </div>
    @endforeach
</div>
@endsection

