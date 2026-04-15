<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Comment;
use App\Http\Requests\CommentRequests;

class CommentController extends Controller
{
    public function store(CommentRequest $request, Item $item)
    {

    }
}
