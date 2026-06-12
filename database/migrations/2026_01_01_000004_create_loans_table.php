<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('borrow_asset');
            $table->string('collateral_asset');
            $table->decimal('principal_amount', 36, 18);
            $table->decimal('accrued_interest', 36, 18)->default(0);
            $table->string('status')->index();
            $table->string('tx_hash')->nullable()->index();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('loans'); }
};
