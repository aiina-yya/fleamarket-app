<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Purchase;
use App\Http\Requests\ProfileRequest;


class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = auth()->user();

        $tab = $request->query('tab', 'sell');

        if($tab === 'sell') {
            $items = $user->items()->get();
        } else {
            $items = Purchase::where('user_id', $user->id)
            ->with('item')
            ->get()
            ->pluck('item');
        }
        return view('profile.show', compact('user', 'items', 'tab'));
    }


    public function edit()
    {
        $user = auth()->user();

        return view('profile.edit', compact('user'));
    }

    public function update(ProfileRequest $request)
    {
        $user = auth()->user();

        $data = [
            'name' => $request->name,
            'post_code'=> $request->post_code,
            'address' => $request->address,
            'building' => $request->building,
        ];

        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = $request->file('profile_image')->store('profile_images', 'public');
        }

        $user->update($data);

        return redirect()->route('profile.show', ['tab' => 'buy']);
    }
}
