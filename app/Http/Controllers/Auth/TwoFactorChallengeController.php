<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Illuminate\Support\Str;
class TwoFactorChallengeController extends Controller
{
    public function create(Request $request)
    {
        $user = $this->pending($request);

        if (! $user) {
            return redirect()->route('login');
        }

        return view('auth.two-factor-challenge', ['email' => $this->maskEmail($user->email)]);
    }
    private function maskEmail(string $email): string
    {
        [$name, $domain] = array_pad(explode('@', $email, 2), 2, '');

        return Str::mask($name, '*', min(2, max(strlen($name) - 1, 0))).'@'.$domain;
    }
    public function store(Request $request, TwoFactorAuthenticationProvider $provider)
    {
        $user = $this->pending($request);

        if (! $user) {
            return redirect()->route('login')->withErrors(['email' => 'Your sign-in expired. Please start again.']);
        }

        $data = $request->validate([
            'code' => ['nullable', 'string'],
            'recovery_code' => ['nullable', 'string'],
        ]);

        $limit = 'two-factor:'.$user->id;

        if (RateLimiter::tooManyAttempts($limit, 5)) {
            $request->session()->forget('two_factor');

            return redirect()->route('login')->withErrors(['email' => 'Too many attempts. Please sign in again.']);
        }

        $valid = false;

        if (! empty($data['code'])) {
            $valid = $provider->verify(decrypt($user->two_factor_secret), $data['code']);
        } elseif (! empty($data['recovery_code'])) {
            $match = collect($user->recoveryCodes())->first(fn ($c) => hash_equals($c, $data['recovery_code']));

            if ($match) {
                $user->replaceRecoveryCode($match);   // each recovery code works once
                $valid = true;
            }
        }

        if (! $valid) {
            RateLimiter::hit($limit, 300);

            return back()->withErrors(['code' => 'That code is not valid.']);
        }

        RateLimiter::clear($limit);
        $remember = (bool) $request->session()->get('two_factor.remember', false);
        $request->session()->forget('two_factor');

        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    private function pending(Request $request): ?User
    {
        $data = $request->session()->get('two_factor');

        if (! $data || now()->timestamp > $data['expires']) {
            $request->session()->forget('two_factor');

            return null;
        }

        return User::find($data['user_id']);
    }
}