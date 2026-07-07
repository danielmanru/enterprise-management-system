<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterStoreRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Exception;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(RegisterStoreRequest $request)
    {
        try {
            $data = $request->validated();
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            event(new Registered($user));
            Auth::login($user);

            return response()->json([
                'success' => true,
                'message' => 'User Registered Successfully',
                'data' => new UserResource($user),
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function login(LoginRequest $request)
    {
        try {
            $data = $request->validated();
            if (! Auth::attempt($data)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email or password is wrong!',
                ], 401);
            }

            $request->session()->regenerate();

            return response()->json([
                'success' => true,
                'message' => 'Login success',
                'data' => true,
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function checkAuthentication()
    {
        if (Auth::guard('web')->check()) {
            return response()->json([
                'success' => true,
                'message' => 'Already authenticated',
            ], 200);
        }
    }

    public function logout(Request $request)
    {
        try {
            Auth::guard('web')->logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            return response()->json([
                'success' => true,
                'message' => 'User has logged out',
                'data' => null,
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function checkEmail(string $email)
    {
        try {
            User::where('email', $email)->firstOrFail();

            return response()->json([
                'success' => true,
                'message' => 'Email is exists',
                'data' => null,
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        try {
            $data = $request->validated();
            Auth::guard('web')->logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();
            $user = User::where('email', $data['email'])->firstOrFail();
            $user->update([
                'password' => $data['password'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Password has been reset, please log in again',
                'data' => null,
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occured',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
