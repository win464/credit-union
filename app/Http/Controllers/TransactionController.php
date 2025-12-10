<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Transaction;

class TransactionController extends Controller {
    public function index(Request $r){
        // national sees all, branch sees branch, customer sees own
    }

    public function show(Transaction $t){ return $t; }
}
