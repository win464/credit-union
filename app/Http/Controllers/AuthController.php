<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Staff;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller {
    public function login(Request $r){
        $r->validate(['email'=>'required','password'=>'required']);
        if (Auth::guard('staff')->attempt($r->only('email','password'))){
            return redirect('/dashboard');
        }
        return back()->withErrors(['email'=>'Invalid credentials']);
    }

    public function logout(Request $r){
        Auth::guard('staff')->logout();
        return redirect()->route('staff.login');
    }
}
