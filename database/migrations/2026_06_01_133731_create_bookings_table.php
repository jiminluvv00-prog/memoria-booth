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
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();

        $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

        $table->foreignId('package_id')->constrained()->cascadeOnDelete();

        $table->string('customer_name');
        $table->string('phone');

        $table->date('event_date');
        $table->time('event_time')->nullable();

        $table->text('location');
        $table->text('notes')->nullable();

        $table->decimal('total_price', 12, 2);

        $table->enum('status', [
            'pending',
            'confirmed',
            'completed',
            'cancelled'
        ])->default('pending');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
