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
        Schema::table('company_insurance_plan_details', function (Blueprint $table) {
            $table->json('policy_document')->nullable()->after('policy_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_insurance_plan_details', function (Blueprint $table) {
            //
        });
    }
};
