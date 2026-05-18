<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;

class RegisterResponse Implements RegisterResponseContract
{
    public function toResponse($request)
    {
        return redirect('/mypage/profile');
    }
}