@extends('layouts,app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/purchase/address.css') }}">
@endsection

@section('content')
<div class="purchase-address">
    <h2 class="purchase-address__heading">住所の変更</h2>

    <div class="purchase-address__inner">
        <form action="{{ route('address.update', $item->id }}" method="post" novalidate>
            @csrf
            <div class="purchase-address__group">
                <label  class="purchase-address__label" for="post-code">郵便番号</label>
                <input class="purchase-address__input" type="text" name="post_code" id="post_code" value="{{ old('post_code', auth()->user()->post_code) }}">
            </div>

            <div class="purchase-address__group">
                <label class="purchase-address__label" for="address">住所</label>
                <input class="purchase-address__input" type="text" name="address" id="address" value="{{ old('address', auth()->user()->address) }}">
            </div>

            <div class="purchase-address__group">
                <label class="purchase-address__label"  for="building">建物名</label>
                <input class="purchase-address__input" type="text" name="building" id="building" value="{{ old('building', auth()->user()->building) }}">
            </div>

            <input class="purchase-address__btn" type="submit" value="更新する">
        </form>
    </div>
</div>
@endsection