@extends('layouts.app')

@section('title', 'إضافة مستخدم جديد')

@section('content')
<div class="col-md-6 mx-auto">
    <div class="card">
        <div class="card-header">إضافة مستخدم جديد</div>
        <div class="card-body">
            <form method="POST" action="{{ route('users.store') }}">
                @csrf
                <div class="form-group mb-3">
                    <label for="name">اسم المستخدم</label>
                    <input type="text" name="name" id="name" class="form-control" required value="{{ old('name') }}">
                </div>
                <div class="form-group mb-3">
                    <label for="email">البريد الإلكتروني</label>
                    <input type="email" name="email" id="email" class="form-control" required value="{{ old('email') }}">
                </div>
                <div class="form-group mb-3">
                    <label for="password">كلمة المرور</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>
                <div class="form-group mb-3">
                    <label for="password_confirmation">تأكيد كلمة المرور</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">حفظ المستخدم</button>
            </form>
        </div>
    </div>
</div>
@endsection 