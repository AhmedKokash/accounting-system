@extends('layouts.app')

@section('title', 'تعديل مستخدم')

@section('content')
<div class="col-md-6 mx-auto">
    <div class="card">
        <div class="card-header">تعديل مستخدم</div>
        <div class="card-body">
            <form method="POST" action="{{ route('users.update', $user) }}">
                @csrf
                @method('PUT')
                <div class="form-group mb-3">
                    <label for="name">اسم المستخدم</label>
                    <input type="text" name="name" id="name" class="form-control" required value="{{ old('name', $user->name) }}">
                </div>
                <div class="form-group mb-3">
                    <label for="email">البريد الإلكتروني</label>
                    <input type="email" name="email" id="email" class="form-control" required value="{{ old('email', $user->email) }}">
                </div>
                <div class="form-group mb-3">
                    <label for="password">كلمة المرور الجديدة (اتركها فارغة إذا لا تريد التغيير)</label>
                    <input type="password" name="password" id="password" class="form-control">
                </div>
                <div class="form-group mb-3">
                    <label for="password_confirmation">تأكيد كلمة المرور</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">تحديث المستخدم</button>
            </form>
        </div>
    </div>
</div>
@endsection 