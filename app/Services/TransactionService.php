<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\Currency;

class TransactionService
{
    public function create(array $data): Transaction
    {
        // جلب الحساب
        $account = \App\Models\Account::find($data['account_id']);
        $balance_before = $account->balance;
        $amount = $data['amount'];
        // تحديد التغيير حسب نوع الحركة
        switch ($data['type']) {
            case 'income':
            case 'debt_in':
                $balance_after = $balance_before + $amount;
                break;
            case 'expense':
            case 'debt_out':
                $balance_after = $balance_before - $amount;
                break;
            case 'transfer':
                $balance_after = $balance_before - $amount;
                break;
            default:
                $balance_after = $balance_before;
        }
        $data['balance_before'] = $balance_before;
        $data['balance_after'] = $balance_after;
        // تحديث رصيد الحساب
        $account->balance = $balance_after;
        $account->save();
        return Transaction::create($data);
    }

    public function update(Transaction $transaction, array $data): Transaction
    {
        $transaction->update($data);
        return $transaction;
    }

    public function addCurrency()
    {
        Currency::create(['name' => 'ليرة سورية', 'code' => 'SYP']);
    }
} 