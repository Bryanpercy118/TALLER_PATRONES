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
        Schema::create('tariffs', function (Blueprint $table) {
            $table->id();
            $table->enum('transport_type', ['bike','escooter']);
            $table->unsignedInteger('per_min');         
            $table->unsignedInteger('daily_cap')->nullable();
            $table->date('starts_at')->nullable();     
            $table->date('ends_at')->nullable();       
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->index(['transport_type','active','starts_at','ends_at']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tariffs');
    }
};
