<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ProfileRequest;


class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = auth()->user();

        $tab = $request->query('tab', 'mylist');

        if($tab === 'sell') {
            $items = $user->items()->get();
        } else {
            $items = $user->items()->latest()->get();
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

        return redirect()->route('/?tab=mylist');
    }
}
