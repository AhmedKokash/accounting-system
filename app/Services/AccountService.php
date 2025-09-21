<?php

namespace App\Services;

use App\Models\Account;
use Illuminate\Support\Facades\Auth;

class AccountService
{
    public function create(array $data): Account
    {
        if (!isset($data['user_id'])) {
            $data['user_id'] = Auth::id();
        }
        return Account::create($data);
    }

    public function update(Account $account, array $data): Account
    {
        $account->update($data);
        return $account;
    }
} 