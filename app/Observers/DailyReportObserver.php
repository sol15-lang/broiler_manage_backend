<?php

namespace App\Observers;

use App\Models\daily_report;
use App\Models\FeedInventory;
use App\Models\MedicineInventory;

class DailyReportObserver
{
    /**
     * Handle the daily_report "created" event.
     */
    public function created(daily_report $daily_report)
    {
        // Subtract feed used
        if ($daily_report->feed_inventory_id && $daily_report->feed_used) {
            $feed_inventory = Feedinventory::find($daily_report->feed_inventory_id);
            if ($feed_inventory) {
                $feed_inventory->quantity -= $daily_report->feed_used;
                $feed_inventory->save();
            }
        }

        // Subtract medicine used
        if ($daily_report->medicine_inventory_id && $daily_report->medicine_used) {
            $medicine_inventory = MedicineInventory::find($daily_report->medicine_inventory_id);
            if ($medicine_inventory) {
                $medicine_inventory->quantity -= $daily_report->medicine_used;
                $medicine_inventory->save();
            }
        }
        // Update current number of birds based on previous report
        $previousReport = daily_report::where('broiler_id', $daily_report->broiler_id)
            ->where('report_date', '<', $daily_report->report_date)
            ->orderBy('report_date', 'desc')
            ->first();

        if ($previousReport) {
            $current = $previousReport->current_number_of_birds - $daily_report->mortality;
        } else {
            // If this is the first report, use the broiler batch's total quantity
            $broiler = $daily_report->broiler;
            $current = $broiler->quantity - $daily_report->mortality;
            
            $daily_report->current_number_of_birds = $current;
            $daily_report->save();
        }
    }

    /**
     * Handle the daily_report "updated" event.
     */
    public function updated(daily_report $daily_report): void
    {
        //
    }

    /**
     * Handle the daily_report "deleted" event.
     */
    public function deleted(daily_report $daily_report): void
    {
        //
    }

    /**
     * Handle the daily_report "restored" event.
     */
    public function restored(daily_report $daily_report): void
    {
        //
    }

    /**
     * Handle the daily_report "force deleted" event.
     */
    public function forceDeleted(daily_report $daily_report): void
    {
        //
    }
}
