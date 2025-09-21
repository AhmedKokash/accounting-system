@extends('layouts.app')

@section('title', 'الملف الشخصي')

@section('content')
<div class="col-12">
    <h2 class="h3 mb-4 page-title">الملف الشخصي</h2>
    <div class="row mt-5 align-items-center">
        <div class="col-md-3 text-center mb-5">
            <div class="avatar avatar-xl">
                <img src="/assets/avatars/face-1.jpg" alt="..." class="avatar-img rounded-circle">
            </div>
        </div>
        <div class="col">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h4 class="mb-1">{{ $user->name }}</h4>
                    <p class="small mb-3"><span class="badge badge-dark">{{ $user->email }}</span></p>
                </div>
            </div>
            <div class="row mb-4">
                <div class="col-md-7">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PATCH')
                        <div class="form-group mb-3">
                            <label for="name">الاسم</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                            @error('name')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="email">البريد الإلكتروني</label>
                            <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                            @error('email')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="password">كلمة المرور الجديدة (اختياري)</label>
                            <input type="password" name="password" id="password" class="form-control">
                            @error('password')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="password_confirmation">تأكيد كلمة المرور</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary">تحديث البيانات</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
@endif
@endsection
