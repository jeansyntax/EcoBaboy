<?php

namespace Database\Seeders;

use App\Models\BeddingLog;
use App\Models\HealthReport;
use App\Models\Pen;
use App\Models\PigBatch;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(SpaceStandardsSeeder::class);

        # demo accounts (password: password) are for local testing only, never run this seeder on a public site
        User::updateOrCreate(['email' => 'admin@bwa.test'], [
            'name' => 'LGU Admin', 'password' => 'password', 'role' => 'admin', 'barangay' => 'Municipal Office',
        ]);

        $farmer = User::updateOrCreate(['email' => 'farmer@bwa.test'], [
            'name' => 'Juan Dela Cruz', 'password' => 'password', 'role' => 'farmer',
            'farm_name' => 'Dela Cruz Hog Farm', 'barangay' => 'Sample Barangay',
        ]);

        if ($farmer->pens()->exists()) return;

        $pen = Pen::create(['user_id' => $farmer->id, 'name' => 'Pen A', 'length_m' => 4, 'width_m' => 3, 'stage' => 'grower', 'space_per_pig' => 0.8]);
        PigBatch::create(['user_id' => $farmer->id, 'pen_id' => $pen->id, 'batch_name' => 'Batch 1', 'stage' => 'grower', 'head_count' => 8, 'avg_weight_kg' => 42, 'date_in' => now()->subDays(30), 'status' => 'active']);
        BeddingLog::create(['user_id' => $farmer->id, 'pen_id' => $pen->id, 'logged_at' => now()->subDays(3), 'depth_cm' => 30, 'moisture' => 'good', 'temperature_c' => 34, 'action' => 'turned']);
        HealthReport::create(['user_id' => $farmer->id, 'pen_id' => $pen->id, 'reported_on' => now()->subDay(), 'barangay' => 'Sample Barangay', 'symptoms' => ['cough'], 'pigs_affected' => 1, 'pigs_dead' => 0, 'severity' => 'low', 'status' => 'open']);
    }
}
