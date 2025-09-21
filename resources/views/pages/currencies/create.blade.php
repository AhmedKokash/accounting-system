@extends('layouts.app')

@section('title', 'إضافة عملة جديدة')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">إضافة عملة جديدة</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('currencies.store') }}">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="name">اسم العملة</label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                            @error('name')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="code">رمز العملة</label>
                            <input type="text" name="code" id="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code') }}" required>
                            @error('code')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="exchange_rate">سعر الصرف</label>
                            <input type="number" step="0.0001" name="exchange_rate" id="exchange_rate" class="form-control @error('exchange_rate') is-invalid @enderror" value="{{ old('exchange_rate', 1) }}" required>
                            @error('exchange_rate')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">حفظ العملة</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 