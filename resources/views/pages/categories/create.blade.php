@php use App\Enums\TransactionType; @endphp
@extends('layouts.app')

@section('title', 'إضافة تصنيف جديد')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">إضافة تصنيف جديد</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('categories.store') }}">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="name">اسم التصنيف</label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                            <small class="form-text text-muted">مثال: راتب، إيجار، تحويل داخلي، دين مستحق ...</small>
                            @error('name')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="type">نوع التصنيف</label>
                            <select name="type" id="type" class="form-control @error('type') is-invalid @enderror" required>
                                <option value="">اختر النوع</option>
                                <option value="income" {{ old('type') == 'income' ? 'selected' : '' }}>إيراد</option>
                                <option value="expense" {{ old('type') == 'expense' ? 'selected' : '' }}>مصروف</option>
                                <option value="transfer" {{ old('type') == 'transfer' ? 'selected' : '' }}>تحويل</option>
                                <option value="debt_in" {{ old('type') == 'debt_in' ? 'selected' : '' }}>سداد دين (داخل)</option>
                                <option value="debt_out" {{ old('type') == 'debt_out' ? 'selected' : '' }}>سداد دين (خارج)</option>
                            </select>
                            <small class="form-text text-muted">
                                اختر نوع التصنيف:
                                <ul>
                                    <li><b>إيراد</b>: مثل الراتب أو دخل إضافي.</li>
                                    <li><b>مصروف</b>: مثل الإيجار أو المشتريات.</li>
                                    <li><b>تحويل</b>: لتحويل الأموال بين الحسابات.</li>
                                    <li><b>سداد دين (داخل)</b>: عندما تستلم مبلغ لسداد دين لك.</li>
                                    <li><b>سداد دين (خارج)</b>: عندما تدفع مبلغ لسداد دين عليك.</li>
                                </ul>
                            </small>
                            @error('type')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">حفظ التصنيف</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 