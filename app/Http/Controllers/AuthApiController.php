<?php

namespace App\Http\Controllers;

use App\ApiResponse;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthApiController extends Controller
{
    use ApiResponse;
    public function register(RegisterRequest $request)
    {
        $data = $request->validated();
        $user = User::create($data);

        return $this->responseSuccess(new UserResource($user));
    }
    public function login(LoginRequest $request)
    {
        $data = $request->validated();

        $user = User::where("email", $data['email'])->first();

        if (!isset($user)) {
            return $this->responseError("user not found");
        }

        // if ($user->password === Hash::make($data['password'])) {
        if (!Hash::check($data['password'], $user->password)) {
            return $this->responseError("wrong password");
        }

        $token = $user->createToken("api-token", ["*"], now()->addDay());

        return $this->responseSuccess([
            'token' => $token->plainTextToken
        ]);
    }
    public function logout(Request $request)
    {
        Auth::user()->currentAccessToken()->delete();

        return $this->responseSuccess([]);
    }
}
