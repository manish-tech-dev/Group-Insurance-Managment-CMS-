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
        Schema::create('company_insurance_plan_details', function (Blueprint $table) {
            $table->id();
            $table->integer('company_id');
            $table->integer('insurer_id');
            $table->unsignedBigInteger('premium_amount');
            $table->string('policy_number');
            $table->unsignedBigInteger('float_balance');
            $table->string('start_date');
            $table->string('end_date');
            $table->integer('tpa_id');
            $table->string('policy_type');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_insurance_plan_details');
    }
};
