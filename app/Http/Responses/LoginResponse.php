<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $role = auth()->user()->role;

        $route = match($role) {
            'admin'   => '/admin/dashboard',
            'manager' => '/manager/dashboard',
            default   => '/dashboard',
        };

        return redirect()->intended($route);
    }
}