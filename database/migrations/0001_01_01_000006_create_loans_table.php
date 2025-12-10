<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->decimal('principal_amount', 18, 2);
            $table->decimal('interest_rate', 8, 4)->nullable();
            $table->decimal('total_payable', 18, 2)->nullable();
            $table->integer('duration_months')->nullable();
            $table->enum('status',['pending','approved','rejected','active','completed','defaulted'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('staff')->nullOnDelete();
            $table->foreignId('disbursed_by')->nullable()->constrained('staff')->nullOnDelete();
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('loans');
    }
};
