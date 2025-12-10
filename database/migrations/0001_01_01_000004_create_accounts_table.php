<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->cascadeOnDelete();
            $table->decimal('balance', 18, 2)->default(0);
            $table->enum('account_type',['savings','fixed','current'])->default('savings');
            $table->enum('status',['active','frozen','closed'])->default('active');
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('accounts');
    }
};
