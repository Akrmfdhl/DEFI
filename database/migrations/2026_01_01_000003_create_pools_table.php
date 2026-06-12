<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pools', function (Blueprint $table) {
            $table->id();
            $table->string('asset')->unique();
            $table->decimal('total_deposits', 36, 18)->default(0);
            $table->decimal('total_borrows', 36, 18)->default(0);
            $table->unsignedInteger('ltv_bps');
            $table->unsignedInteger('liquidation_threshold_bps');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('pools'); }
};
