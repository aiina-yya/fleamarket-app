<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\PurchaseRequest;
use App\Models\Purchase;
use App\Models\Item;
use App\Models\User;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;

class PurchaseController extends Controller
{
    public function create(Item $item)
    {
        $user = auth()->user();

        return view('purchase.create', compact('item', 'user'));
    }

    public function store(PurchaseRequest $request, Item $item)
    {
        Purchase::create([
            'user_id' => auth()->id(),
            'item_id' => $item->id,
            'amount' => $item->price,
            'payment_method' => $request->payment_method,
            'post_code' => session('purchase_post_code') ?? auth()->user()->post_code,
            'address' => session('purchase_address') ?? auth()->user()->address,
            'building' => session('purchase_building') ?? auth()->user()->building,
        ]);

        return redirect ('items.index')
        ->with('success', '購入が完了しました');
    }

    public function checkout(Request $request, Item $item)
    {
        session([
            'purchase_item_id' => $item_id,
            'purchase_payment_method' => $request->payment_method,
            'purchase_post_code' => auth()->user()->post_code,
            'purchase_address' => auth()->user()->address,
            'purchase_building' => auth()->user()->building,
        ]);

        Stripe::setApiKey(config('services.stripe.secret'));

        
    }
}
