@extends('layouts.app')

@section('title', 'قائمة الحركات المالية')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>قائمة الحركات المالية</span>
                    <a href="{{ route('transactions.create') }}" class="btn btn-primary btn-sm">إضافة حركة مالية جديدة</a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>الحساب</th>
                                <th>التصنيف</th>
                                <th>نوع العملية</th>
                                <th>المبلغ</th>
                                <th>العملة</th>
                                <th>الوصف</th>
                                <th>العمليات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->id }}</td>
                                    <td>{{ $transaction->account ? $transaction->account->name : '-' }}</td>
                                    <td>{{ $transaction->category ? $transaction->category->name : '-' }}</td>
                                    <td>
                                        @switch($transaction->type)
                                            @case('income') إيراد @break
                                            @case('expense') مصروف @break
                                            @case('transfer') تحويل @break
                                            @case('debt_in') سداد دين (داخل) @break
                                            @case('debt_out') سداد دين (خارج) @break
                                            @default -
                                        @endswitch
                                    </td>
                                    <td>{{ $transaction->amount }}</td>
                                    <td>{{ $transaction->currency_code }}</td>
                                    <td>{{ $transaction->description }}</td>
                                    <td>
                                        <a href="{{ route('transactions.show', $transaction->id) }}" class="btn btn-info btn-sm">عرض</a>
                                        <a href="{{ route('transactions.edit', $transaction->id) }}" class="btn btn-warning btn-sm">تعديل</a>
                                        <form action="{{ route('transactions.destroy', $transaction->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من حذف الحركة المالية؟')">حذف</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">لا توجد حركات مالية مسجلة.</td>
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