<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AddressRequest;
use App\Models\Item;

class AddressController extends Controller
{
    public function edit()
    {
        $item = Item::findOrFail($itemId);

        return view('profile.edit', compact('item'));

    }

    public function update(AddressRequest $request, $itemId)
    {
        $item = Item::findOrFail($itemId);

        $item->update([
            'address' => $request->address,
        ]);

        return redirect()->route('purchase.create' ,$itemId);
    }
}
