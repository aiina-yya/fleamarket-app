<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorite;
use App\Models\Item;

class FavoriteController extends Controller
{
    public function toggle(Item $item)
    {
        $item->favorites()->toggle(auth()->id());

        return back();
    }
}
