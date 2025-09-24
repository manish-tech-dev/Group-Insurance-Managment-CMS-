<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Insurer;
class InsurerListSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $insurers = [
            ['insurer_name' => 'acko'],
            ['insurer_name' => 'aditya birla'],
            ['insurer_name' => 'aviva life'],
            ['insurer_name' => 'bajaj'],
            ['insurer_name' => 'birla life'],
            ['insurer_name' => 'care'],
            ['insurer_name' => 'chola'],
            ['insurer_name' => 'edelweiss'],
            ['insurer_name' => 'exide life'],
            ['insurer_name' => 'future'],
            ['insurer_name' => 'go digit'],
            ['insurer_name' => 'hdfc ergo'],
            ['insurer_name' => 'hdfc life'],
            ['insurer_name' => 'icici'],
            ['insurer_name' => 'icici pru'],
            ['insurer_name' => 'iffco'],
            ['insurer_name' => 'liberty'],
            ['insurer_name' => 'magama']
        ];

        foreach ($insurers as $insurer) {
            Insurer::updateOrCreate(
                ['insurer_name' => $insurer['insurer_name']], //this is the if condition to check value is exsits or not
                ['insurer_name' => $insurer['insurer_name']] //this is the value to insert or update
            );
        }
    }
}
