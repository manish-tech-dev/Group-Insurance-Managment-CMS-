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
        Schema::table('employee_member_details', function (Blueprint $table) {
            $table->string('name')->after('employee_id');
            $table->string('email')->after('name');
            $table->string('phone')->after('email');
            $table->string('gender')->after('phone');
            $table->date('dob')->after('gender');
            $table->string('employee_id')->change();
            $table->dropColumn('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employee_member_details', function (Blueprint $table) {
            //
        });
    }
};
