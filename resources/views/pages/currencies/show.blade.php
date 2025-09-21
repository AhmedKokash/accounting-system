@extends('layouts.app')

@section('title', 'تفاصيل العملة')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">تفاصيل العملة</div>
                <div class="card-body">
                    <ul class="list-group">
                        <li class="list-group-item"><strong>اسم العملة:</strong> {{ $currency->name }}</li>
                        <li class="list-group-item"><strong>رمز العملة:</strong> {{ $currency->code }}</li>
                        <li class="list-group-item"><strong>سعر الصرف:</strong> {{ $currency->exchange_rate }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 