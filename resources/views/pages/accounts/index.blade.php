@extends('layouts.app')

@section('title', 'قائمة الحسابات')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>قائمة الحسابات</span>
                    <a href="{{ route('accounts.create') }}" class="btn btn-primary btn-sm">إضافة حساب جديد</a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>اسم الحساب</th>
                                <th>العملة</th>
                                <th>الرصيد</th>
                                <th>العمليات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($accounts as $account)
                                <tr>
                                    <td>{{ $account->id }}</td>
                                    <td>{{ $account->name }}</td>
                                    <td>{{ $account->currency ? $account->currency->name . ' (' . $account->currency->code . ')' : '-' }}</td>
                                    <td>{{ $account->balance }}</td>
                                    <td>
                                        <a href="{{ route('accounts.show', $account->id) }}" class="btn btn-info btn-sm">عرض</a>
                                        <a href="{{ route('accounts.edit', $account->id) }}" class="btn btn-warning btn-sm">تعديل</a>
                                        <form action="{{ route('accounts.destroy', $account->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من حذف الحساب؟')">حذف</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">لا توجد حسابات مسجلة.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 