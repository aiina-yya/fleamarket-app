<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ProfileRequest;


class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();

        $tab = $request->query('tab', 'mylist');

        if($tab === 'sell') {
            $items = $user->items()->get();
        } else {
            $items = $user->items()->latest()->get();
        }
        return view('profile.mypage', compact('users', 'items', 'tab'));
    }


    public function edit()
    {
        $user = auth()->user();

        return view('profile.edit', compact('user'));
    }

    public function update(ProfileRequest $request)
    {
        $user = auth()->user();

        if ($request->hasFile('profile_image')) {

        $path = $request->file('profile_image')->store('profile_images', 'public');

        $user->profile_image = $path;
        }

        $user->update([
            'name' => $request->name,
            'post_code' => $request->post_code,
            'address' => $request->address,
            'building' => $request->building,
            'profile_image' => $path,
        ]);

        return redirect()->route('profile.edit');
    }
}
