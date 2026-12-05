<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Actions\ConfirmTwoFactorAuthentication;
use Laravel\Fortify\Actions\DisableTwoFactorAuthentication;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Actions\GenerateNewRecoveryCodes;
use App\Http\Controllers\Controller;
class TwoFactorController extends Controller
{
    public function enable(Request $request, EnableTwoFactorAuthentication $enable)
    {
        $this->checkPassword($request);

        $enable($request->user());
        $user = $request->user()->fresh();

        // Not active until confirmed with a first valid code.
        return response()->json([
            'otpauth_url' => $user->twoFactorQrCodeUrl(),   // let the app render the QR
            'qr_svg' => $user->twoFactorQrCodeSvg(),
            'secret' => decrypt($user->two_factor_secret),  // for manual entry
        ]);
    }

    public function confirm(Request $request, ConfirmTwoFactorAuthentication $confirm)
    {
        $request->validate(['code' => 'required|string']);

        $confirm($request->user(), $request->code);   // throws a 422 on a wrong code

        return response()->json([
            'recovery_codes' => json_decode(decrypt($request->user()->fresh()->two_factor_recovery_codes), true),
        ]);
    }

    public function regenerate(Request $request, GenerateNewRecoveryCodes $generate)
    {
        $this->checkPassword($request);
        $generate($request->user());

        return response()->json([
            'recovery_codes' => json_decode(decrypt($request->user()->fresh()->two_factor_recovery_codes), true),
        ]);
    }

    public function disable(Request $request, DisableTwoFactorAuthentication $disable)
    {
        $this->checkPassword($request);
        $disable($request->user());

        return response()->noContent();
    }

    private function checkPassword(Request $request): void
    {
        $request->validate(['password' => 'required|string']);

        if (! Hash::check($request->password, $request->user()->password)) {
            throw ValidationException::withMessages(['password' => ['Incorrect password.']]);
        }
    }
}