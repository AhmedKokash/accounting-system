<?php

namespace App\Enums;

enum TransactionType: string
{
    case INCOME = 'income';
    case EXPENSE = 'expense';
    case TRANSFER = 'transfer';
    case DEBT_IN = 'debt_in';
    case DEBT_OUT = 'debt_out';
} 