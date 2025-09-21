@extends('layouts.app')

@section('title', 'قائمة العملات')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>قائمة العملات</span>
                    <a href="{{ route('currencies.create') }}" class="btn btn-primary btn-sm">إضافة عملة جديدة</a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>اسم العملة</th>
                                <th>رمز العملة</th>
                                <th>سعر الصرف</th>
                                <th>العمليات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($currencies as $currency)
                                <tr>
                                    <td>{{ $currency->id }}</td>
                                    <td>{{ $currency->name }}</td>
                                    <td>{{ $currency->code }}</td>
                                    <td>{{ $currency->exchange_rate }}</td>
                                    <td>
                                        <a href="{{ route('currencies.show', $currency->id) }}" class="btn btn-info btn-sm">عرض</a>
                                        <a href="{{ route('currencies.edit', $currency->id) }}" class="btn btn-warning btn-sm">تعديل</a>
                                        <form action="{{ route('currencies.destroy', $currency->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من حذف العملة؟')">حذف</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">لا توجد عملات مسجلة.</td>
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