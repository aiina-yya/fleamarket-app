<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Requests\ExhibitionRequest;
use App\Models\Item;
Use App\Models\Category;


class ItemController extends Controller
{
    public function index()
    {
        $items = Item::all();

        return view ('items.index', compact('items'));
    }

    public function mylist()
        {
            if (!Auth::check()) {
                $items = [];
                return view('items.mylist', compact('items'));
            }

            $items = [];
            return view('items.mylist', compact('items'));
        }

    public function show(Item $item)
    {
        $item->load([
            'categories',
            'comments.user',
            'favoritedUsers',
        ])->loadCount([
            'favoritedUsers',
            'Comments']);

        return view('items.show', compact('item'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('items.create', compact('categories'));
    }

    public function store(ExhibitionRequest $request)
    {
        $path = $request->file('image')->store('images', 'public');

        $item = Item::create([
            'user_id' => auth()->id(),
            'image' => $path,
            'name' => $request->name,
            'condition' => $request->condition,
            'brand'=> $request->brand,
            'description'=> $request->description,
            'price'=> $request->price,
        ]);

        $item->categories()->sync($request->category_ids);

        return redirect()->route('profile.show');
    }
}

