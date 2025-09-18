<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();

            $table->unsignedInteger('user_id');
            $table->foreign('user_id')
                  ->references('id')->on('users')
                  ->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('transport_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();

            $table->foreignId('origin_station_id')->constrained('stations')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('destination_station_id')->nullable()->constrained('stations')->cascadeOnUpdate()->nullOnDelete();

            $table->dateTime('started_at');
            $table->dateTime('ended_at')->nullable();

            $table->unsignedInteger('duration_minutes')->nullable();
            $table->decimal('cost', 10, 2)->nullable();

            $table->enum('payment_method', ['cash'])->default('cash');
            $table->enum('status', ['open','closed'])->default('open');

            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['transport_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('loans');
    }
};
