@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/purchase/create.css') }}">
@endsection

@section('content')
<form action="{{ route('purchase.checkout', $item->id) }}" method="post">
            @csrf
<div class="purchase-create">
    <div class="purchase-create__main">
        <div class="purchase-create__item-image-wrapper">
            <img class="purchase-create__item-image" src="{{ asset('storage/' .$item->image) }}" alt="{{ $item->name }}">

            <div class="purchase-create__item-info">

            <h2 class="purchase-create__item-name">{{ $item->name }}</h2>

            <p class="purchase-create__item-price">¥{{ number_format($item->price) }}</p>
            </div>
        </div>

        <hr class="purchase-create__divider">

        <div class="purchase-create__payment">
            <label class="purchase-create__payment-label">支払い方法
            </label>
            <select class="purchase-create__payment-select" name="payment_method">
                <option value="">選択してください</option>
                <option value="1">コンビニ払い</option>
                <option value="2">カード払い</option>
            </select>
        </div>

        <hr class="purchase-create__divider">

        <div class="purchase-create__address">
            <div class="purchase-create__address-header">

                <h3 class="purchase-create__address-heading">配送先</h3>
                <a class="purchase-create__address-update" href="{{ route('address.edit', $item->id) }}">変更する</a>
            </div>
            <div class="purchase-create__address-body">
                <p class="purchase-create__address-post_code">〒{{ session('purchase_post_code', auth()->user()->post_code) }}</p>

                <p class="purchase-create__address-address">{{ session('purchase_address',auth()->user()->address) }}</p>

                @if(session('purchase_building', auth()->user()->building))
                    <p class="purchase-create__address-building">{{ session('purchase_building', auth()->user()->building) }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="purchase-create__summary">
        <div class="purchase-create__summary-box">
            <div class="purchase-create__summary-row">
                <span>商品代金</span>
                <span>¥{{ number_format($item->price) }}</span>
            </div>
            <div class="purchase-create__summary-row">
                <span>
                    @if($payment_method ==1)カード払い
                    @elseif($payment_method == 2)コンビニ払い
                    @endif
                </span>
            </div>
        </div>

            <button class="purchase-create__submit-btn" type="submit">購入する</button>
        </form>
    </div>
</div>
@endsection