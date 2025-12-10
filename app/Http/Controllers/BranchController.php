<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Branch;

class BranchController extends Controller {
    public function index(){ return Branch::all(); } // restricted to national_admin via middleware
    public function store(Request $r){ /* create branch - check national role */ }
    public function show(Branch $branch){ return $branch; }
    public function update(Request $r, Branch $branch){ /* edit */ }
    public function destroy(Branch $branch){ /* delete/soft-delete */ }
}
