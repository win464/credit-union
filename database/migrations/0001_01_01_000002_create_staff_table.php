<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('role',['national_admin','branch_manager','loan_officer','teller'])->default('teller');
            $table->enum('status',['active','suspended'])->default('active');
            $table->rememberToken()->nullable();
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('staff');
    }
};

