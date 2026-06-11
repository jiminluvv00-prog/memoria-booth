<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('booking_id');

            $table->string('bank_name');

            $table->string('account_name');

            $table->string('proof');

            $table->enum(
                'status',
                [
                    'pending',
                    'verified',
                    'rejected'
                ]
            )->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};