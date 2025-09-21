@extends('layouts.guest')

@section('title', 'تسجيل حساب جديد')

@section('content')
<div class="wrapper vh-100">
  <div class="row align-items-center h-100">
    <form class="col-lg-6 col-md-8 col-10 mx-auto" method="POST" action="{{ route('register') }}">
      @csrf
      <div class="mx-auto text-center my-4">
        <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="/">
          <svg version="1.1" id="logo" class="navbar-brand-img brand-md" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 120 120" xml:space="preserve">
            <g>
              <polygon class="st0" points="78,105 15,105 24,87 87,87  " />
              <polygon class="st0" points="96,69 33,69 42,51 105,51  " />
              <polygon class="st0" points="78,33 15,33 24,15 87,15  " />
            </g>
          </svg>
        </a>
        <h2 class="my-3">Register</h2>
      </div>
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
        @error('email')<div class="text-danger mt-2">{{ $message }}</div>@enderror
      </div>
      <div class="form-row">
        <div class="form-group col-md-12">
          <label for="name">Name</label>
          <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
          @error('name')<div class="text-danger mt-2">{{ $message }}</div>@enderror
        </div>
      </div>
      <hr class="my-4">
      <div class="row mb-4">
        <div class="col-md-6">
          <div class="form-group">
            <label for="password">New Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
            @error('password')<div class="text-danger mt-2">{{ $message }}</div>@enderror
          </div>
          <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
          </div>
        </div>
        <div class="col-md-6">
          <p class="mb-2">Password requirements</p>
          <p class="small text-muted mb-2"> To create a new password, you have to meet all of the following requirements: </p>
          <ul class="small text-muted pl-4 mb-0">
            <li> Minimum 8 character </li>
            <li>At least one special character</li>
            <li>At least one number</li>
            <li>Can't be the same as a previous password </li>
          </ul>
        </div>
      </div>
      <button class="btn btn-lg btn-primary btn-block" type="submit">Sign up</button>
      <p class="mt-5 mb-3 text-muted text-center">© 2020</p>
    </form>
  </div>
</div>
@endsection
