@extends('layouts.app')

@section('title', 'تفاصيل الحركة المالية')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">تفاصيل الحركة المالية</div>
                <div class="card-body">
                    <ul class="list-group">
                        <li class="list-group-item"><strong>الحساب:</strong> {{ $transaction->account ? $transaction->account->name : '-' }}</li>
                        <li class="list-group-item"><strong>التصنيف:</strong> {{ $transaction->category ? $transaction->category->name : '-' }}</li>
                        <li class="list-group-item"><strong>نوع العملية:</strong> 
                            @switch($transaction->type)
                                @case('income') إيراد @break
                                @case('expense') مصروف @break
                                @case('transfer') تحويل @break
                                @case('debt_in') سداد دين (داخل) @break
                                @case('debt_out') سداد دين (خارج) @break
                                @default -
                            @endswitch
                        </li>
                        <li class="list-group-item"><strong>المبلغ:</strong> {{ $transaction->amount }}</li>
                        <li class="list-group-item"><strong>العملة:</strong> {{ $transaction->currency_code }}</li>
                        <li class="list-group-item"><strong>الوصف:</strong> {{ $transaction->description }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 