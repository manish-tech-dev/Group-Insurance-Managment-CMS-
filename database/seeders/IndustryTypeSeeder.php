<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\IndustryType;
class IndustryTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $industryTypes = [
            ['industry_type' => 'it/bpo'],
            ['industry_type' => 'manufacturing'],
            ['industry_type' => 'consultancy service'],
            ['industry_type' => 'bfsi'],
            ['industry_type' => 'staff solution'],
            ['industry_type' => 'others'],
        ];
        foreach($industryTypes as $indusry){
            IndustryType::updateOrCreate(
                ['industry_name' => $indusry['industry_type']],
                ['industry_name' => $indusry['industry_type']]
            );
        }
    }
}
