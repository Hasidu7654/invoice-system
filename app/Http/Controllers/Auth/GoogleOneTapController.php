<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class GoogleOneTapController extends Controller
{
    public function handle(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => 'Invalid token'], 422);
        }

        try {
            $client = new \Google\Client(['client_id' => config('services.google.client_id')]);
            $payload = $client->verifyIdToken($request->token);

            if (!$payload) {
                return response()->json(['error' => 'Invalid token'], 422);
            }

            $email = $payload['email'];
            $name = $payload['name'];
            $googleId = $payload['sub'];

            $user = User::where('email', $email)->first();

            if (!$user) {
                $user = User::create([
                    'name' => $name,
                    'email' => $email,
                    'provider_id' => $googleId,
                    'provider_name' => 'google',
                    'password' => bcrypt(\Illuminate\Support\Str::random(32)),
                ]);
            } elseif (!$user->provider_id) {
                $user->update([
                    'provider_id' => $googleId,
                    'provider_name' => 'google',
                ]);
            }

            Auth::login($user);

            return response()->json([
                'user' => $user,
                'redirect' => url('/dashboard'), // Add redirect URL
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Google Auth Error: ' . $e->getMessage());
            return response()->json(['error' => 'Authentication failed'], 422);
        }
    }
}
