<?php

namespace App\Commands;

use App\Models\ScheduleModel;
use App\Models\SlotModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class CleanupSchedules extends BaseCommand
{
    protected $group       = 'Custom';
    protected $name        = 'schedule:cleanup';
    protected $description = 'Delete expired schedules and slots';

    public function run(array $params)
    {
        $today = date('Y-m-d');

        $scheduleModel = new ScheduleModel();
        $slotModel     = new SlotModel();

        // Fetch expired schedules
        $expiredSchedules = $scheduleModel->where('end_date <', $today)->findAll();

        $deletedCount = 0;

        foreach ($expiredSchedules as $schedule) {
            // Delete related slots first
            $slotModel->where('schedule_id', $schedule['schedule_id'])->delete();

            // Delete the schedule
            $scheduleModel->delete($schedule['schedule_id']);
            $deletedCount++;
        }

        CLI::write("✅ Expired schedules deleted: {$deletedCount}", 'green');
    }
}
