<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\PurchaseRequest;
use App\Models\Purchase;
use App\Models\Item;
use App\Models\User;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;

class PurchaseController extends Controller
{
    public function create(Request $request, Item $item)
    {
        $user = auth()->user();

        $payment_method = $request->payment_method ?? 2;

        return view('purchase.create', compact(
            'item',
            'user',
            'payment_method'
        ));
    }

    public function store(PurchaseRequest $request, Item $item)
    {
        Purchase::create([
            'user_id' => auth()->id(),
            'item_id' => $item->id,
            'price' => $item->price,
            'payment_method' => $request->payment_method,
            'post_code' => session('purchase_post_code') ?? auth()->user()->post_code,
            'address' => session('purchase_address') ?? auth()->user()->address,
            'building' => session('purchase_building') ?? auth()->user()->building,
        ]);

        return redirect()->route ('items.index');
    }

    public function checkout(Request $request, Item $item)
    {
        session([
            'purchase_item_id' => $item->id,
            'purchase_payment_method' => $request->payment_method,
            'purchase_post_code' => auth()->user()->post_code,
            'purchase_address' => auth()->user()->address,
            'purchase_building' => auth()->user()->building,
        ]);

        Stripe::setApiKey(config('services.stripe.secret'));

        $session = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],

            'line_items' => [[
                'price_data' => [
                    'currency' => 'jpy',
                    'product_data' => [
                        'name' => $item->name,
                    ],
                    'unit_amount' => $item->price,
                ],
                'quantity' => 1,
            ]],

            'mode' => 'payment',

            'success_url' => route('purchase.success'),
            'cancel_url' => route('purchase.cancel'),
        ]);

        return redirect($session->url);
    }

    public function success()
    {
        $item_id = session('purchase_item_id');
        $payment_method = session('purchase_payment_method');
        $post_code = session('purchase_post_code');
        $address = session('purchase_address');
        $building = session('purchase_building');

        $item= Item::findOrFail($item_id);

    DB::transaction(function () use (
        $item,
        $payment_method,
        $post_code,
        $address,
        $building,
    ){
        $freshItem = Item::lockForUpdate()->find($item->id);

        if($freshItem->is_sold) {
            throw new \Exception('売り切れ');
        }

        Purchase::create([
            'user_id' => auth()->id(),
            'item_id' => $item->id,
            'price' => $item->price,
            'payment_method' => $payment_method,
            'post_code' => $post_code,
            'address' => $address,
            'building' => $building,
        ]);

        $freshItem->update([
            'is_sold' => true,
        ]);
    });

        session()->forget([
            'purchase_item_id',
            'purchase_payment_method',
            'purchase_post_code',
            'purchase_address',
            'purchase_building',
        ]);

            return redirect()->route('items.index');
    }

    public function cancel()
    {
        return redirect()->route('items.index');

    }
}