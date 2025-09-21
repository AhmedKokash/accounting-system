@extends('layouts.app')
@section('title', 'تأكيد كلمة المرور')
@section('content')
<div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
    {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
</div>

<form method="POST" action="{{ route('password.confirm') }}">
    @csrf

    <!-- Password -->
    <div>
        <label for="password">{{ __('Password') }}</label>

        <input id="password" class="block mt-1 w-full form-control" type="password" name="password" required autocomplete="current-password" />

        @error('password')<div class="text-danger mt-2">{{ $message }}</div>@enderror
    </div>

    <div class="flex justify-end mt-4">
        <button type="submit" class="btn btn-primary">{{ __('Confirm') }}</button>
    </div>
</form>
@endsection
