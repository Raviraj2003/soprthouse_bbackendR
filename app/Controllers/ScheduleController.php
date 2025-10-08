<?php
namespace App\Controllers;

use App\Models\ScheduleModel;
use App\Models\SlotModel;
use CodeIgniter\RESTful\ResourceController;

class ScheduleController extends ResourceController
{
    protected $format = 'json';

    // Create schedule and save frontend slots
    public function create()
    {
        $data = $this->request->getJSON(true);

        if (
            !$data || 
            !isset(
                $data['turf_id'], 
                $data['sport_id'], 
                $data['day'], 
                $data['start_time'], 
                $data['end_time'], 
                $data['slot_duration'], 
                $data['start_date'],   // required now
                $data['end_date'],     // required now
                $data['slots']
            )
        ) {
            return $this->fail('Invalid data');
        }

        $scheduleModel = new ScheduleModel();
        $slotModel = new SlotModel();

        // Create schedule
        $scheduleId = uniqid('sch_');
        $scheduleData = [
            'schedule_id'   => $scheduleId,
            'turf_id'       => $data['turf_id'],
            'sport_id'      => $data['sport_id'],
            'day'           => $data['day'],
            'start_date'    => $data['start_date'], // New
            'end_date'      => $data['end_date'],   // New
            'start_time'    => $data['start_time'],
            'end_time'      => $data['end_time'],
            'slot_duration' => $data['slot_duration'],
            'status'        => 'Y',
            'is_deleted'    => 'N',
        ];

        if (!$scheduleModel->insert($scheduleData)) {
            return $this->fail('Failed to create schedule');
        }

        // Save slots (frontend provides them)
        foreach ($data['slots'] as $slot) {
            $slotId = uniqid('slot_');
            $slotData = [
                'slot_id'       => $slotId,
                'schedule_id'   => $scheduleId,
                'turf_id'       => $data['turf_id'],
                'sport_id'      => $data['sport_id'],
                'day'           => $data['day'],
                'start_time'    => $slot['start_time'],
                'end_time'      => $slot['end_time'],
                'valid_from'    => $data['start_date'], // New (optional)
                'valid_to'      => $data['end_date'],   // New (optional)
                'active_status' => 'Y',
                'is_deleted'    => 'N',
            ];
            $slotModel->insert($slotData);
        }

        return $this->respondCreated([
            'message'     => 'Schedule and slots saved successfully',
            'schedule_id' => $scheduleId
        ]);
    }

    // Get all schedules
    public function index()
    {
        $scheduleModel = new ScheduleModel();
        return $this->respond($scheduleModel->findAll());
    }
}
