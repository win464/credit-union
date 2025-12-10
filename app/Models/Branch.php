<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model {
    use HasFactory;

    protected $fillable = ['name','code','region','address','phone','status'];

    public function staff(){ return $this->hasMany(Staff::class); }
    public function customers(){ return $this->hasMany(Customer::class); }
    public function accounts(){ return $this->hasMany(Account::class); }
    public function loans(){ return $this->hasMany(Loan::class); }
    public function transactions(){ return $this->hasMany(Transaction::class); }
}
