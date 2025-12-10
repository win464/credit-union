<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Staff extends Authenticatable {
    protected $table = 'staff';
    protected $fillable = ['branch_id','name','email','password','role','status'];
    protected $hidden = ['password'];

    public function branch(){ return $this->belongsTo(Branch::class); }
    public function transactions(){ return $this->hasMany(Transaction::class, 'staff_id'); }

    public function isRole($role){ return $this->role === $role; }
    public function hasAnyRole(array $roles){ return in_array($this->role, $roles); }
}
