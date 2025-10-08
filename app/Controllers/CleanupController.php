<?php
namespace App\Controllers;

use App\Models\ScheduleModel;
use App\Models\SlotModel;
use CodeIgniter\RESTful\ResourceController;

class CleanupController extends ResourceController
{
    protected $format = 'json';

    public function run()
    {
        $today = date('Y-m-d');

        $scheduleModel = new ScheduleModel();
        $slotModel     = new SlotModel();

        $expiredSchedules = $scheduleModel->where('end_date <', $today)->findAll();
        $deletedCount = 0;

        foreach ($expiredSchedules as $schedule) {
            $slotModel->where('schedule_id', $schedule['schedule_id'])->delete();
            $scheduleModel->delete($schedule['schedule_id']);
            $deletedCount++;
        }

        return $this->respond([
            'message' => 'Cleanup executed',
            'deleted_schedules' => $deletedCount
        ]);
    }
}
