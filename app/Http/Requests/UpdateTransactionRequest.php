<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\TransactionType;

class UpdateTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'account_id' => 'required|exists:accounts,id',
            'category_id' => 'required|exists:categories,id',
            'type' => 'required|in:' . implode(',', array_column(TransactionType::cases(), 'value')),
            'amount' => 'required|numeric',
            'currency_code' => 'required|string|max:10',
            'description' => 'nullable|string',
        ];
    }
} 