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
        Schema::create('case_registrations', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->nullable();
            $table->string('case_number')->nullable();
            $table->string('client_name');
            $table->string('other_side');
            $table->string('cort_name');
            $table->integer('payment')->nullable();
            $table->string('mobile_no');
            $table->string('case_date');
            $table->string('next_date')->nullable();
            $table->string('status')->default("Pending");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('case_registrations');
    }
};
