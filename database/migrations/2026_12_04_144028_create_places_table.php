<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('places', function (Blueprint $table) {
            $table->id();
			$table->foreignId('user_id')->constrained()->cascadeOnDelete();
			$table->foreignId('category_id')->constrained()->restrictOnDelete();
			$table->string('name', 100);
			$table->string('location');
			$table->text('description')->nullable();
			$table->unsignedInteger('estimated_cost')->default(0);
			$table->enum('priority', ['rendah', 'sedang', 'tinggi'])->default('sedang');
			$table->enum('status', ['wishlist', 'dikunjungi'])->default('wishlist');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('places');
    }
};
