<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Staff;
use App\Models\Branch;
use Illuminate\Support\Facades\Hash;

class InitialSeeder extends Seeder {
    public function run(){
        $hq = Branch::create(['name'=>'Head Office','code'=>'HQ','region'=>'National','address'=>'HQ Address']);
        Staff::create([
            'branch_id'=>$hq->id,
            'name'=>'Super Admin',
            'email'=>'admin@example.com',
            'password'=>Hash::make('secret123'),
            'role'=>'national_admin',
            'status'=>'active'
        ]);
    }
}
