@php use App\Enums\TransactionType; @endphp
@extends('layouts.app')

@section('title', 'تعديل التصنيف')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">تعديل التصنيف</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('categories.update', $category->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-3">
                            <label for="name">اسم التصنيف</label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $category->name) }}" required>
                            @error('name')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="type">نوع التصنيف</label>
                            <select name="type" id="type" class="form-control @error('type') is-invalid @enderror" required>
                                <option value="">اختر النوع</option>
                                <option value="income" {{ old('type', $category->type) == 'income' ? 'selected' : '' }}>إيراد</option>
                                <option value="expense" {{ old('type', $category->type) == 'expense' ? 'selected' : '' }}>مصروف</option>
                                <option value="transfer" {{ old('type', $category->type) == 'transfer' ? 'selected' : '' }}>تحويل</option>
                                <option value="debt_in" {{ old('type', $category->type) == 'debt_in' ? 'selected' : '' }}>سداد دين (داخل)</option>
                                <option value="debt_out" {{ old('type', $category->type) == 'debt_out' ? 'selected' : '' }}>سداد دين (خارج)</option>
                            </select>
                            @error('type')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">تحديث التصنيف</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 