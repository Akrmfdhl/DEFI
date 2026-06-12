<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('collateral_positions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('asset');
            $table->decimal('amount', 36, 18);
            $table->string('tx_hash')->nullable()->index();
            $table->timestamps();
            $table->unique(['user_id', 'asset']);
        });
    }
    public function down(): void { Schema::dropIfExists('collateral_positions'); }
};
