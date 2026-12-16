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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('ref_id')->nullable();
            $table->bigInteger('ref_user')->nullable();
            $table->string('name');
            $table->string('email')->unique();
            $table->tinyInteger('status')->default(0);
            $table->string('reg_date')->nullable();
            $table->string('phone')->nullable();
            $table->string('user_type')->nullable();
            $table->string('user_image')->nullable();
            $table->text('address')->nullable();
            $table->string('pass_reset_code')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->rememberToken();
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
        Schema::dropIfExists('users');
    }
};
