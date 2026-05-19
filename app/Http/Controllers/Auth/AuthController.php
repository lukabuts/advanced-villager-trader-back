<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class AuthController extends Controller
{
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::create([
            'username'     => $request->username,
            'email'        => $request->email,
            'password'     => Hash::make($request->password),
        ]);

        return $this->issueTokenResponse($user, $request->remember ?? false);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $login = $request->login;

        $credentials = [
            filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username' => $login,
            'password' => $request->password,
        ];

        if (!Auth::attempt($credentials)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }
        
        $user = Auth::user();

        return $this->issueTokenResponse($user, $request->remember ?? false);
    }
    
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out'])->cookie(Cookie::forget('token'));
    }

    public function destroy(Request $request): JsonResponse
    {
        $request->user()->delete();
        return response()->json(null, 204);
    }

    public function me(Request $request): UserResource
    {
        $userId = $request->user()->id;
        $user = User::with(['worlds.villagers.trades'])->findOrFail($userId);
        return new UserResource($user);
    }

    private function issueTokenResponse(User $user, bool $remember = false): JsonResponse
    {
        $minutes = $remember
            ? 60 * 24 * 30  // 30 days
            : 60 * 24;      // 1 day

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'user' => new UserResource($user),
        ])->cookie(
            'token',
            $token,
            $minutes,
            '/',
            null,
            true,
            true,
            false,
            'strict'
        );
    }
}
