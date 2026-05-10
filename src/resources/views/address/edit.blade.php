@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/address/edit.css') }}">
@endsection

@section('content')
<div class="address-edit">
    <h2 class="address-edit__heading">住所の変更</h2>
    @if ($errors->any())
    @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach
@endif

    <form action="{{ route('address.update', $item->id) }}" method="post" novalidate>
            @csrf

        <div class="address-edit__inner">
            <div class="address-edit__group">
                <label  class="address-edit__label" for="post-code">郵便番号</label>
                <input class="address-edit__input" type="text" name="post_code" id="post_code" value="{{ old('post_code', session('purchase_post_code', auth()->user()->post_code)) }}">
            </div>

            <div class="address-edit__group">
                <label class="address-edit__label" for="address">住所</label>
                <input class="address-edit__input" type="text" name="address" id="address" value="{{ old('address', session('purchase_address',auth()->user()->address)) }}">
            </div>

            <div class="address-edit__group">
                <label class="address-edit__label"  for="building">建物名</label>
                <input class="address-edit__input" type="text" name="building" id="building" value="{{ old('building', session('purchase_building', auth()->user()->building)) }}">
            </div>

            <input class="address-edit__btn" type="submit" value="更新する">
        </div>
    </form>
</div>
@endsection