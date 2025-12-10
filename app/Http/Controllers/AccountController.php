<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Account;
use App\Models\Transaction;

class AccountController extends Controller {
    public function deposit(Request $r, Account $account){
        // check staff permissions, create transaction, update balance, audit
    }
    public function withdraw(Request $r, Account $account){
        // similar
    }
    public function show(Account $account){ return $account->load('customer','transactions'); }
}
