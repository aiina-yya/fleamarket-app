<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Requests\CommentRequest;
use App\Http\Requests\ExhibitionRequest;
use App\Models\Item;
use App\Models\Category;


class ItemController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'recommend');
        $keyword = $request->keyword;

        if ($tab === 'mylist'){
            if (!auth()->check()) {
            return redirect()->route('login');
            }
            $items = auth()->user()->favorites()
            ->when($keyword, function ($query, $keyword) {
                $query->where('name', 'like', '%' .$keyword .'%');
            })
                ->get();
        } else {
            $items = Item::when(auth()->check(), function ($query) {
                $query->where('user_id', '!=', auth()->id());
            })
            ->when($keyword, function ($query, $keyword) {
                $query->where('name','like', '%' .$keyword . '%');
            })
            ->get();
        }

        return view ('items.index', compact('items', 'tab'));
    }

    public function show(Item $item)
    {
        $item->load([
            'categories',
            'comments',
            'favorites',
        ])->loadCount([
            'favorites',
            'comments']);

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
            'brand'=> $request->brand ?: null,
            'description'=> $request->description,
            'price'=> $request->price,
        ]);

        $item->categories()->sync($request->category_ids);

        return redirect()->route('profile.mypage');
    }
}

