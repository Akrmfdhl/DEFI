<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('price_feeds', function (Blueprint $table) {
            $table->id();
            $table->string('asset_address')->index();
            $table->decimal('price_usd', 36, 18);
            $table->unsignedBigInteger('block_number')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('price_feeds'); }
};
