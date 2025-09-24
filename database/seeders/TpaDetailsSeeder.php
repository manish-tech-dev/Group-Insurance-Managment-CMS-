<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TpaDetails;
class TpaDetailsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tpaDetails = [
            ['tpa_name' => 'health india'],
            ['tpa_name' => 'icici'],
            ['tpa_name' => 'paramount'],
            ['tpa_name' => 'future'],
            ['tpa_name' => 'care'],
            ['tpa_name' => 'raksha'],
            ['tpa_name' => 'na'],
        ];
        foreach($tpaDetails as $tpaDetail){
            TpaDetails::updateOrCreate(
                ['tpa_name' => $tpaDetail['tpa_name']],
                ['tpa_name' => $tpaDetail['tpa_name']]
            );
        }
    }
}
