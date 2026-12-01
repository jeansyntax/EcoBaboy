<?php

namespace Database\Seeders;

use App\Models\SpaceStandard;
use Illuminate\Database\Seeder;

class SpaceStandardsSeeder extends Seeder
{
    public function run(): void
    {
        # starting values only, edit them in Admin > Space standards
        $rows = [
            ['weaner', 'Weaner', '10-25 kg', 0.40],
            ['grower', 'Grower', '25-60 kg', 0.80],
            ['finisher', 'Finisher', '60-100 kg', 1.20],
            ['sow', 'Sow', '150+ kg', 2.50],
        ];
        foreach ($rows as [$stage, $label, $range, $space]) {
            SpaceStandard::updateOrCreate(['stage' => $stage], ['label' => $label, 'weight_range' => $range, 'space_per_pig' => $space]);
        }
    }
}
