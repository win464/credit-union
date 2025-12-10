<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;

class Customer extends Authenticatable {
    protected $fillable = ['branch_id','name','phone','email','national_id','address','dob','password','account_number','status'];
    protected $hidden = ['password'];

    public function branch(){ return $this->belongsTo(Branch::class); }
    public function accounts(){ return $this->hasMany(Account::class); }
    public function loans(){ return $this->hasMany(Loan::class); }
    public function transactions(){ return $this->hasMany(Transaction::class); }
}
