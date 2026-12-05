@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-9">
    <h2 class="mb-3">My profile</h2>
    <div class="row g-4">
      <div class="col-md-3">@include('profile._menu')</div>

      <div class="col-md-9">
        <form method="POST" action="{{ route('profile.update') }}" class="card p-4 mb-4">
          @csrf @method('PUT')
          <h5>Your details</h5>
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $user->name) }}" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email', $user->email) }}" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div><button class="btn btn-primary">Save changes</button></div>
        </form>

        <form method="POST" action="{{ route('profile.password') }}" class="card p-4">
          @csrf @method('PUT')
          <h5>Change password</h5>
          <div class="mb-3">
            <label class="form-label">Current password</label>
            <input class="form-control @if($errors->password->has('current_password')) is-invalid @endif" type="password" name="current_password" required autocomplete="current-password">
            @if($errors->password->has('current_password'))<div class="invalid-feedback">{{ $errors->password->first('current_password') }}</div>@endif
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label">New password</label>
              <input class="form-control @if($errors->password->has('password')) is-invalid @endif" type="password" name="password" required autocomplete="new-password">
              @if($errors->password->has('password'))<div class="invalid-feedback">{{ $errors->password->first('password') }}</div>@endif
            </div>
            <div class="col-md-6">
              <label class="form-label">Confirm new password</label>
              <input class="form-control" type="password" name="password_confirmation" required autocomplete="new-password">
            </div>
          </div>
          <div><button class="btn btn-primary">Change password</button></div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection