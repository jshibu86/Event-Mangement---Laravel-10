<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Actions\ConfirmTwoFactorAuthentication;
use Laravel\Fortify\Actions\DisableTwoFactorAuthentication;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Actions\GenerateNewRecoveryCodes;

class SecurityController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        $pending = $user->two_factor_secret && ! $user->two_factor_confirmed_at;

        return view('profile.security', [
            'enabled' => (bool) $user->two_factor_confirmed_at,
            'pending' => (bool) $pending,
            'qr' => $pending ? $user->twoFactorQrCodeSvg() : null,
            'secret' => $pending ? decrypt($user->two_factor_secret) : null,
        ]);
    }

    public function enable(Request $request, EnableTwoFactorAuthentication $enable)
    {
        $this->checkPassword($request);
        $enable($request->user());

        return redirect()->route('profile.security');   // shows the QR (pending until confirmed)
    }

    public function confirm(Request $request, ConfirmTwoFactorAuthentication $confirm)
    {
        $request->validate(['code' => ['required', 'string']]);

        $confirm($request->user(), $request->input('code'));   // wrong code: errors in the "confirmTwoFactorAuthentication" bag

        return redirect()->route('profile.security')
            ->with('recovery_codes', json_decode(decrypt($request->user()->fresh()->two_factor_recovery_codes), true))
            ->with('status', 'Two-factor authentication is on.');
    }

    public function regenerate(Request $request, GenerateNewRecoveryCodes $generate)
    {
        $this->checkPassword($request);
        $generate($request->user());

        return redirect()->route('profile.security')
            ->with('recovery_codes', json_decode(decrypt($request->user()->fresh()->two_factor_recovery_codes), true));
    }

    public function disable(Request $request, DisableTwoFactorAuthentication $disable)
    {
        $this->checkPassword($request);
        $disable($request->user());

        return redirect()->route('profile.security')->with('status', 'Two-factor authentication is off.');
    }

    private function checkPassword(Request $request): void
    {
        $request->validate(['password' => ['required', 'string']]);

        if (! Hash::check($request->password, $request->user()->password)) {
            throw ValidationException::withMessages(['password' => 'Incorrect password.']);
        }
    }
}