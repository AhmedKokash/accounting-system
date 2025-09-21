<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Account;
use App\Models\Category;
use App\Models\Currency;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Services\TransactionService;
use App\Enums\TransactionType;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TransactionController extends Controller
{
    protected TransactionService $transactionService;

    public function __construct(TransactionService $transactionService)
    {
        $this->transactionService = $transactionService;
    }

    public function index(): View
    {
        $transactions = Transaction::with(['account', 'category'])->get();
        return view('pages.transactions.index', compact('transactions'));
    }

    public function create(): View
    {
        $accounts = Account::all();
        $categories = Category::all();
        $currencies = Currency::all();
        $types = TransactionType::cases();
        return view('pages.transactions.create', compact('accounts', 'categories', 'currencies', 'types'));
    }

    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        $this->transactionService->create($request->validated());
        return redirect()->route('transactions.index')->with('success', 'تمت إضافة الحركة المالية بنجاح');
    }

    public function show(Transaction $transaction): View
    {
        $transaction->load(['account', 'category']);
        return view('pages.transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction): View
    {
        $accounts = Account::all();
        $categories = Category::all();
        $currencies = Currency::all();
        $types = TransactionType::cases();
        return view('pages.transactions.edit', compact('transaction', 'accounts', 'categories', 'currencies', 'types'));
    }

    public function update(UpdateTransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        $this->transactionService->update($transaction, $request->validated());
        return redirect()->route('transactions.show', $transaction->id)->with('success', 'تم تحديث الحركة المالية بنجاح');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        $transaction->delete();
        return redirect()->route('transactions.index')->with('success', 'تم حذف الحركة المالية بنجاح');
    }
}
