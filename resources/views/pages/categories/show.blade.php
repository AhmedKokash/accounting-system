@extends('layouts.app')

@section('title', 'تفاصيل التصنيف')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">تفاصيل التصنيف</div>
                <div class="card-body">
                    <ul class="list-group">
                        <li class="list-group-item"><strong>اسم التصنيف:</strong> {{ $category->name }}</li>
                        <li class="list-group-item"><strong>نوع التصنيف:</strong> 
                            @switch($category->type)
                                @case('income') إيراد @break
                                @case('expense') مصروف @break
                                @case('transfer') تحويل @break
                                @case('debt_in') سداد دين (داخل) @break
                                @case('debt_out') سداد دين (خارج) @break
                                @default -
                            @endswitch
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 