<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\PurchaseRequest;
use App\Models\Purchase;
use App\Models\Item;
use App\Models\User;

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
            'address' => session('purchase_address') ?? auth()->user()->address,
        ]);

        return redirect ('items,index');
    }
}
