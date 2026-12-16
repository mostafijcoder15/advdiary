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
        Schema::create('case_next_schedules', function (Blueprint $table) {
            $table->id();
            $table->integer('case_registration_id');
            $table->string('next_date');
            $table->string('case_rejon');
            $table->string('payment')->nullable();
            $table->string('remark')->nullable();
            $table->string('status');
            $table->text('case_document')->nullable();
            $table->string('file_name')->nullable();
            $table->string('file_extention')->nullable();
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
        Schema::dropIfExists('case_next_schedules');
    }
};
