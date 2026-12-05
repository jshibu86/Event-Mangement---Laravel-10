@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-9">
    <h2 class="mb-3">My profile</h2>
    <div class="row g-4">
      <div class="col-md-3">@include('profile._menu')</div>

      <div class="col-md-9">
        @if($errors->any() && ! $errors->confirmTwoFactorAuthentication->any())
          <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        @if(session('recovery_codes'))
          <div class="alert alert-warning">
            <strong>Save these recovery codes now.</strong> Each works once, and they are shown only this time.
            <pre class="mb-0 mt-2">{{ implode("\n", session('recovery_codes')) }}</pre>
          </div>
        @endif

        <div class="card p-4">
          <h5>Two-factor authentication</h5>

          @if($enabled)
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="badge text-bg-success"><i class="bi bi-shield-check"></i> On</span>
                <span class="text-muted">Signing in asks for a 6-digit code from your authenticator app.</span>
            </div>

            <hr>

            <h6 class="mb-1">Recovery codes</h6>
            <p class="text-muted small mb-2">
                Backup codes you can type instead of the 6-digit code if you lose your phone.
                Each code works once. Making new codes cancels the old ones, and the new codes are shown only once, so save them.
            </p>
            <form method="post" action="{{ route('profile.two-factor.recovery') }}" class="mb-4">@csrf
                <label class="form-label small mb-1">Confirm your password</label>
                <input type="password" name="password" class="form-control mb-2" placeholder="Your password" required>
                <button class="btn btn-outline-secondary btn-sm">Generate new recovery codes</button>
            </form>

            <hr>

            <h6 class="mb-1 text-danger">Turn off two-factor authentication</h6>
            <p class="text-muted small mb-2">
                Your account will go back to password-only sign-in, which is less secure.
            </p>
            <form method="post" action="{{ route('profile.two-factor.disable') }}">@csrf @method('DELETE')
                <label class="form-label small mb-1">Confirm your password</label>
                <input type="password" name="password" class="form-control mb-2" placeholder="Your password" required>
                <button class="btn btn-outline-danger btn-sm"
                        onclick="return confirm('Turn off two-factor authentication?')">Turn off</button>
            </form>

          @elseif($pending)
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="badge text-bg-warning">Setup not finished</span>
                <span class="text-muted">Two-factor authentication is not active until you finish step 2.</span>
            </div>

            <hr>

            <h6 class="mb-1">Step 1: Add this account to your authenticator app</h6>
            <p class="text-muted small mb-2">
                Open Google Authenticator, Authy or 1Password on your phone, choose "Add account", and scan this QR code.
            </p>
            <div class="mb-2" style="max-width:200px">{!! $qr !!}</div>
            <p class="small text-muted mb-4">
                Can't scan it? Choose "Enter a setup key" in the app and type this key: <code>{{ $secret }}</code>
            </p>

            <hr>

            <h6 class="mb-1">Step 2: Enter the code to confirm</h6>
            <p class="text-muted small mb-2">
                Type the 6-digit code the app now shows for this account. After this, you will get your recovery codes. Save them.
            </p>
            <form method="post" action="{{ route('profile.two-factor.confirm') }}" class="mb-4">@csrf
                <input name="code" class="form-control mb-2 @if($errors->confirmTwoFactorAuthentication->has('code')) is-invalid @endif"
                    inputmode="numeric" maxlength="6" autocomplete="one-time-code" placeholder="6-digit code" required>
                @if($errors->confirmTwoFactorAuthentication->has('code'))
                <div class="invalid-feedback d-block mb-2">{{ $errors->confirmTwoFactorAuthentication->first('code') }}</div>
                @endif
                <button class="btn btn-primary btn-sm">Confirm and turn on</button>
            </form>

            <hr>

            <h6 class="mb-1">Cancel setup</h6>
            <p class="text-muted small mb-2">Changed your mind? This removes the setup, and nothing changes for your sign-in.</p>
            <form method="post" action="{{ route('profile.two-factor.disable') }}">@csrf @method('DELETE')
                <label class="form-label small mb-1">Confirm your password</label>
                <input type="password" name="password" class="form-control mb-2" placeholder="Your password" required>
                <button class="btn btn-outline-secondary btn-sm">Cancel setup</button>
            </form>

            @else
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="badge text-bg-secondary"><i class="bi bi-shield-x"></i> Off</span>
                <span class="text-muted">You sign in with your password only.</span>
            </div>

            <hr>

            <h6 class="mb-1">Add a second step to sign-in</h6>
            <p class="text-muted small mb-2">
                With two-factor authentication on, signing in needs your password <strong>and</strong> a 6-digit code from an
                authenticator app on your phone. Even if someone learns your password, they can't get in without your phone.
            </p>
            <ul class="small text-muted mb-3">
                <li>You need an authenticator app (Google Authenticator, Authy or 1Password).</li>
                <li>You will get recovery codes to use if you lose your phone.</li>
                <li>It takes about a minute to set up.</li>
            </ul>
            <form method="post" action="{{ route('profile.two-factor.enable') }}">@csrf
                <label class="form-label small mb-1">Confirm your password to start</label>
                <input type="password" name="password" class="form-control mb-2" placeholder="Your password" required>
                <button class="btn btn-primary btn-sm">Set up two-factor authentication</button>
            </form>
            @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection