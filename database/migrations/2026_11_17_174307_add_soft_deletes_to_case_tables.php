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
        Schema::table('case_registrations', function (Blueprint $table) {
            if (!Schema::hasColumn('case_registrations', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        Schema::table('case_next_schedules', function (Blueprint $table) {
            if (!Schema::hasColumn('case_next_schedules', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('case_registrations', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('case_next_schedules', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
