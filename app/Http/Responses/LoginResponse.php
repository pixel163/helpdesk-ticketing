<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = $request->user();

        if ($user->role === 'it_support') {
            return redirect()->route('it.tickets.index');
        }

        return redirect()->route('employee.tickets.index');
    }
}
