<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Staff;

class StaffController extends Controller {
    public function index(){ /* national sees all, branch manager sees branch staff */ }
    public function store(Request $r){ /* create staff for branch */ }
    public function update(Request $r, Staff $staff){ /* change role/status */ }
}
