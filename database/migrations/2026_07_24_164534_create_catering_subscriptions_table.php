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
        Schema::create('catering_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->string('email');
            $table->string('booking_trx_id')->unique();
            $table->string('proof');
            $table->unsignedInteger('total_amount');
            $table->unsignedInteger('total_tax_amount');
            $table->unsignedInteger('price');
            $table->unsignedInteger('quantity');
            $table->date('started_at');
            $table->date('ended_at');
            $table->unsignedInteger('duration');
            $table->foreignId('catering_package_id')->constrained('catering_packages')->cascadeOnDelete();
            $table->foreignId('catering_tier_id')->constrained('catering_tiers')->cascadeOnDelete();
            $table->boolean('is_paid')->default(false);
            $table->text('address');
            $table->string('post_code');
            $table->text('notes')->nullable();
            $table->string('delivery_time');
            $table->string('city');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catering_subscriptions');
    }
};
