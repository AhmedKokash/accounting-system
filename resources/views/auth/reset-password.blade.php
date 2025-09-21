@extends('layouts.app')

@section('title', 'إعادة تعيين كلمة المرور')

@section('content')
<div class="wrapper vh-100">
  <div class="row align-items-center h-100">
    <form class="col-lg-3 col-md-4 col-10 mx-auto text-center" method="POST" action="{{ route('password.update') }}">
      @csrf
      <input type="hidden" name="token" value="{{ $request->route('token') }}">
      <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="/">
        <svg version="1.1" id="logo" class="navbar-brand-img brand-md" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 120 120" xml:space="preserve">
          <g>
            <polygon class="st0" points="78,105 15,105 24,87 87,87  " />
            <polygon class="st0" points="96,69 33,69 42,51 105,51  " />
            <polygon class="st0" points="78,33 15,33 24,15 87,15  " />
          </g>
        </svg>
      </a>
      <h1 class="h6 mb-3">Reset Password</h1>
      <div class="form-group">
        <label for="email" class="sr-only">Email address</label>
        <input type="email" id="email" name="email" class="form-control form-control-lg" placeholder="Email address" required autofocus value="{{ old('email', $request->email) }}">
        @error('email')<div class="text-danger mt-2">{{ $message }}</div>@enderror
      </div>
      <div class="form-group">
        <label for="password" class="sr-only">Password</label>
        <input type="password" id="password" name="password" class="form-control form-control-lg" placeholder="Password" required>
        @error('password')<div class="text-danger mt-2">{{ $message }}</div>@enderror
      </div>
      <div class="form-group">
        <label for="password_confirmation" class="sr-only">Confirm Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control form-control-lg" placeholder="Confirm Password" required>
      </div>
      <button class="btn btn-lg btn-primary btn-block" type="submit">Reset Password</button>
      <p class="mt-5 mb-3 text-muted">© 2020</p>
    </form>
  </div>
</div>
@endsection
