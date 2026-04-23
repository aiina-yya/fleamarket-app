@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/items/index.css') }}">
@endsection

@section('content')
<div class="items-tab">
    <a class="items-tab__link {{ $tab === 'recommend' ? 'active' : '' }}" href="/">おすすめ</a>
    <a class="items-tab__link {{ $tab === 'mylist' ? 'active' : '' }}" href="/?tab=mylist">マイリスト</a>
</div>
<div class="items-list">
    @foreach ($items as $item)
    <div class="item-card">
        <a href="{{ route('items.show', $item->id) }}">
            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">
            <p>{{ $item->name }}</p>
        </a>
    </div>
    @endforeach
</div>
@endsection('content')

