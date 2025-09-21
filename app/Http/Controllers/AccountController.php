<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Currency;
use App\Http\Requests\StoreAccountRequest;
use App\Http\Requests\UpdateAccountRequest;
use App\Services\AccountService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Traits\HasRoles;

class AccountController extends Controller
{
    protected AccountService $accountService;

    public function __construct(AccountService $accountService)
    {
        $this->accountService = $accountService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): \Illuminate\View\View
    {
        $user = Auth::user();
        if ($user->hasRole('admin') || $user->hasRole('superadmin')) {
            $accounts = \App\Models\Account::with('currency')->get();
        } else {
            $accounts = \App\Models\Account::with('currency')->where('user_id', $user->id)->get();
        }
        return view('pages.accounts.index', compact('accounts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $currencies = Currency::all();
        return view('pages.accounts.create', compact('currencies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAccountRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        $this->accountService->create($data);
        return redirect()->route('accounts.index')->with('success', 'تم إضافة الحساب بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(Account $account): \Illuminate\View\View
    {
        $user = Auth::user();
        if (!($user->hasRole('admin') || $user->hasRole('superadmin')) && $account->user_id !== $user->id) {
            abort(403, 'غير مصرح لك بعرض هذا الحساب');
        }
        return view('pages.accounts.show', compact('account'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Account $account): \Illuminate\View\View
    {
        $user = Auth::user();
        if (!($user->hasRole('admin') || $user->hasRole('superadmin')) && $account->user_id !== $user->id) {
            abort(403, 'غير مصرح لك بتعديل هذا الحساب');
        }
        $currencies = \App\Models\Currency::all();
        return view('pages.accounts.edit', compact('account', 'currencies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAccountRequest $request, Account $account): \Illuminate\Http\RedirectResponse
    {
        $this->accountService->update($account, $request->validated());
        return redirect()->route('pages.accounts.show', $account->id)->with('success', 'تم تحديث الحساب بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Account $account): \Illuminate\Http\RedirectResponse
    {
        $user = Auth::user();
        if (!($user->hasRole('admin') || $user->hasRole('superadmin')) && $account->user_id !== $user->id) {
            abort(403, 'غير مصرح لك بحذف هذا الحساب');
        }
        $account->delete();
        return redirect()->route('accounts.index')->with('success', 'تم حذف الحساب بنجاح');
    }
}
