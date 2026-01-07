<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CreateUserService;

class UserController extends Controller
{
    public function store(Request $request, CreateUserService $service)
    {
        $user = $service->execute(
            $request->input('name'),
            $request->input('email'),
            $request->input('password')
        );

        return response()->json($user, 201);
    }
}
