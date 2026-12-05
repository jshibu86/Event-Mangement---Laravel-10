<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;

class AuthTokenController extends Controller
{
    /**
     * Get an API token
     *
     * Send the token on every other request as `Authorization: Bearer <token>`.
     * If the user has two-factor authentication on, this returns HTTP 202 with a
     * `challenge_token` instead. Send it to `auth/two-factor-challenge` with a code to get the token.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'device_name' => ['required', 'string', 'max:100'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The supplied login details are incorrect.'],
            ]);
        }

        if ($user->two_factor_secret && $user->two_factor_confirmed_at) {
            $challenge = Str::random(64);
            Cache::put($this->challengeKey($challenge), [
                'user_id' => $user->id,
                'device_name' => $data['device_name'],
            ], now()->addMinutes(5));

            return response()->json([
                'two_factor' => true,
                'challenge_token' => $challenge,
            ], 202);
        }

        return $this->tokenResponse($user, $data['device_name']);
    }

    /**
     * Finish a two-factor login
     *
     * Send the `challenge_token` from the login response plus either a 6-digit `code`
     * from the authenticator app or one `recovery_code`.
     */
    public function challenge(Request $request, TwoFactorAuthenticationProvider $provider): JsonResponse
    {
        $data = $request->validate([
            'challenge_token' => ['required', 'string'],
            'code' => ['nullable', 'string'],
            'recovery_code' => ['nullable', 'string'],
        ]);

        $payload = Cache::get($this->challengeKey($data['challenge_token']));

        if (! $payload) {
            throw ValidationException::withMessages([
                'challenge_token' => ['This login has expired. Please sign in again.'],
            ]);
        }

        $limit = 'two-factor:'.$payload['user_id'];

        if (RateLimiter::tooManyAttempts($limit, 5)) {
            Cache::forget($this->challengeKey($data['challenge_token']));

            throw ValidationException::withMessages([
                'code' => ['Too many attempts. Please sign in again.'],
            ]);
        }

        $user = User::findOrFail($payload['user_id']);
        $valid = false;

        if (! empty($data['code'])) {
            $valid = $provider->verify(decrypt($user->two_factor_secret), $data['code']);
        } elseif (! empty($data['recovery_code'])) {
            $match = collect($user->recoveryCodes())
                ->first(fn ($c) => hash_equals($c, $data['recovery_code']));

            if ($match) {
                $user->replaceRecoveryCode($match);
                $valid = true;
            }
        }

        if (! $valid) {
            RateLimiter::hit($limit, 300);

            throw ValidationException::withMessages(['code' => ['The code is not valid.']]);
        }

        RateLimiter::clear($limit);
        Cache::forget($this->challengeKey($data['challenge_token']));

        return $this->tokenResponse($user, $payload['device_name']);
    }

    /** Current user */
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json($user->only('id', 'name', 'email') + [
            'two_factor_enabled' => (bool) $user->two_factor_confirmed_at,
        ]);
    }

    /** Sign out (revokes the token that made this request) */
    public function destroy(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Signed out.']);
    }

    private function tokenResponse(User $user, string $device): JsonResponse
    {
        return response()->json([
            'token' => $user->createToken($device)->plainTextToken,
            'user' => $user->only('id', 'name', 'email'),
        ]);
    }

    private function challengeKey(string $challenge): string
    {
        return 'two-factor-challenge:'.hash('sha256', $challenge);
    }
}