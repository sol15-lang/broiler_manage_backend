<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DailyReport;

class DailyReportsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /**
         * Broiler Batch 1 (broiler_id = 1)
         * Feed Cycle: C1 Starter Feed → C2 Grower Feed
         * Medicines: Antibiotic (Day 1), Vaccine (Day 3), Vitamins (Day 5)
         */

        // Day 1 - Arrival, Starter feed, Antibiotic
        DailyReport::create([
            'broiler_id' => 1,
            'report_date' => '2025-09-01',
            'mean_weight' => 0.25,
            'mortality' => 2,
            'feed_category_id' => 1, // C1 Starter Feed
            'feed_quantity_used' => 10,
            'medicine_category_id' => 5, // Antibiotic
            'medicine_quantity_used' => 1,
            'notes' => 'Chicks arrived, starter feed introduced, antibiotic given for protection.',
        ]);

        // Day 2 - Continued Starter feed
        DailyReport::create([
            'broiler_id' => 1,
            'report_date' => '2025-09-02',
            'mean_weight' => 0.35,
            'mortality' => 1,
            'feed_category_id' => 1,
            'feed_quantity_used' => 12,
            'medicine_category_id' => null,
            'medicine_quantity_used' => null,
            'notes' => 'Chicks adapting, feed intake increasing.',
        ]);

        // Day 3 - Vaccine administered
        DailyReport::create([
            'broiler_id' => 1,
            'report_date' => '2025-09-03',
            'mean_weight' => 0.50,
            'mortality' => 0,
            'feed_category_id' => 1,
            'feed_quantity_used' => 15,
            'medicine_category_id' => 6, // Vaccine
            'medicine_quantity_used' => 1,
            'notes' => 'Vaccination carried out, no mortality today.',
        ]);

        // Day 4 - Starter feed
        DailyReport::create([
            'broiler_id' => 1,
            'report_date' => '2025-09-04',
            'mean_weight' => 0.65,
            'mortality' => 1,
            'feed_category_id' => 1,
            'feed_quantity_used' => 18,
            'medicine_category_id' => null,
            'medicine_quantity_used' => null,
            'notes' => 'Minor mortality, flock showing steady growth.',
        ]);

        // Day 5 - Vitamins given
        DailyReport::create([
            'broiler_id' => 1,
            'report_date' => '2025-09-05',
            'mean_weight' => 0.80,
            'mortality' => 0,
            'feed_category_id' => 2, // Switched to C2 Grower Feed
            'feed_quantity_used' => 20,
            'medicine_category_id' => 7, // Vitamin
            'medicine_quantity_used' => 1,
            'notes' => 'Transition to grower feed, vitamins added for support.',
        ]);

        // Day 6 - Grower feed continues
        DailyReport::create([
            'broiler_id' => 1,
            'report_date' => '2025-09-06',
            'mean_weight' => 1.00,
            'mortality' => 0,
            'feed_category_id' => 2,
            'feed_quantity_used' => 22,
            'medicine_category_id' => null,
            'medicine_quantity_used' => null,
            'notes' => 'Growth is on target, no health issues.',
        ]);

        // Day 7 - Grower feed
        DailyReport::create([
            'broiler_id' => 1,
            'report_date' => '2025-09-07',
            'mean_weight' => 1.20,
            'mortality' => 0,
            'feed_category_id' => 2,
            'feed_quantity_used' => 25,
            'medicine_category_id' => null,
            'medicine_quantity_used' => null,
            'notes' => 'Good flock health, strong weight gain observed.',
        ]);

        /**
         * Broiler Batch 2 (broiler_id = 2)
         * Similar cycle but slightly different numbers
         */

        // Day 1 - Starter feed, Vitamins
        DailyReport::create([
            'broiler_id' => 2,
            'report_date' => '2025-09-01',
            'mean_weight' => 0.28,
            'mortality' => 3,
            'feed_category_id' => 1,
            'feed_quantity_used' => 11,
            'medicine_category_id' => 7, // Vitamin
            'medicine_quantity_used' => 1,
            'notes' => 'Batch 2 started with vitamins to support weaker chicks.',
        ]);

        // Day 2
        DailyReport::create([
            'broiler_id' => 2,
            'report_date' => '2025-09-02',
            'mean_weight' => 0.38,
            'mortality' => 1,
            'feed_category_id' => 1,
            'feed_quantity_used' => 13,
            'medicine_category_id' => null,
            'medicine_quantity_used' => null,
            'notes' => 'Slight mortality, rest of the flock stable.',
        ]);

        // Day 3 - Vaccine
        DailyReport::create([
            'broiler_id' => 2,
            'report_date' => '2025-09-03',
            'mean_weight' => 0.55,
            'mortality' => 0,
            'feed_category_id' => 1,
            'feed_quantity_used' => 16,
            'medicine_category_id' => 6, // Vaccine
            'medicine_quantity_used' => 1,
            'notes' => 'Vaccination successful, no losses today.',
        ]);

        // Day 4
        DailyReport::create([
            'broiler_id' => 2,
            'report_date' => '2025-09-04',
            'mean_weight' => 0.70,
            'mortality' => 2,
            'feed_category_id' => 1,
            'feed_quantity_used' => 17,
            'medicine_category_id' => null,
            'medicine_quantity_used' => null,
            'notes' => 'Minor losses, otherwise good progress.',
        ]);

        // Day 5 - Switch to grower feed
        DailyReport::create([
            'broiler_id' => 2,
            'report_date' => '2025-09-05',
            'mean_weight' => 0.90,
            'mortality' => 0,
            'feed_category_id' => 2, // C2 Grower Feed
            'feed_quantity_used' => 21,
            'medicine_category_id' => 5, // Antibiotic
            'medicine_quantity_used' => 1,
            'notes' => 'Introduced grower feed, additional antibiotic as precaution.',
        ]);

        // Day 6
        DailyReport::create([
            'broiler_id' => 2,
            'report_date' => '2025-09-06',
            'mean_weight' => 1.10,
            'mortality' => 0,
            'feed_category_id' => 2,
            'feed_quantity_used' => 23,
            'medicine_category_id' => null,
            'medicine_quantity_used' => null,
            'notes' => 'Batch 2 performing well on grower feed.',
        ]);

        // Day 7
        DailyReport::create([
            'broiler_id' => 2,
            'report_date' => '2025-09-07',
            'mean_weight' => 1.25,
            'mortality' => 0,
            'feed_category_id' => 2,
            'feed_quantity_used' => 26,
            'medicine_category_id' => null,
            'medicine_quantity_used' => null,
            'notes' => 'Strong growth trend, mortality stabilized.',
        ]);
    }
}
