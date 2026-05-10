<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AddressRequest;
use App\Models\Item;
use App\Models\Purchase;

class AddressController extends Controller
{
    public function edit(Item $item)
    {
        if ($item->is_sold) {
            abort(403);
        }

        return view('address.edit', compact('item'));
    }

    public function update(AddressRequest $request, Item $item)
    {
        if ($item->is_sold) {
            abort(403);
        }

        session([
            'purchase_post_code' => $request->post_code,
            'purchase_address' => $request->address,
            'purchase_building' => $request->building,
        ]);

        return redirect()->route('purchase.create' ,$item->id);
    }
}
