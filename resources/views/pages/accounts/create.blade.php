@extends('layouts.app')

@section('title', 'إضافة حساب جديد')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">إضافة حساب جديد</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('accounts.store') }}">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="name">اسم الحساب</label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                            @error('name')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="currency_id">العملة</label>
                            <select name="currency_id" id="currency_id" class="form-control @error('currency_id') is-invalid @enderror" required>
                                <option value="">اختر العملة</option>
                                @foreach($currencies as $currency)
                                    <option value="{{ $currency->id }}" {{ old('currency_id') == $currency->id ? 'selected' : '' }}>{{ $currency->name }} ({{ $currency->code }})</option>
                                @endforeach
                            </select>
                            @error('currency_id')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="balance">الرصيد الابتدائي</label>
                            <input type="number" step="0.01" name="balance" id="balance" class="form-control @error('balance') is-invalid @enderror" value="{{ old('balance', 0) }}" required>
                            @error('balance')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">حفظ الحساب</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 