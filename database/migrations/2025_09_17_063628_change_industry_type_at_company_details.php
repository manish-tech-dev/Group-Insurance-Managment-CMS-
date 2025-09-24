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
        Schema::table('company_details', function (Blueprint $table) {
            $table->dropColumn('industry_type'); // remove varchar column
        });

        Schema::table('company_details', function (Blueprint $table) {
            $table->integer('industry_id')->nullable()->after('user_id'); // create integer column
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_details', function (Blueprint $table) {
            //
        });
    }
};
