@extends('layouts.app')

@section('title', 'تفاصيل الحساب')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">تفاصيل الحساب</div>
                <div class="card-body">
                    <ul class="list-group">
                        <li class="list-group-item"><strong>اسم الحساب:</strong> {{ $account->name }}</li>
                        <li class="list-group-item"><strong>العملة:</strong> {{ $account->currency ? $account->currency->name . ' (' . $account->currency->code . ')' : '-' }}</li>
                        <li class="list-group-item"><strong>الرصيد:</strong> {{ $account->balance }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 