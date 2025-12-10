<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller {
    public function index(Request $r){
        $user = $r->user(); // staff guard
        if ($user->role === 'national_admin') return Customer::all();
        return Customer::where('branch_id', $user->branch_id)->get();
    }

    public function store(Request $r){
        // create customer (teller/manager)
    }

    public function show(Customer $customer){
        // enforce: staff can view according to branch; customers can view self
    }

    public function resetPassword(Customer $customer){ /* branch-level action */ }
}
