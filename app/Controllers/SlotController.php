<?php
namespace App\Controllers;

use App\Models\ScheduleModel;
use App\Models\SlotModel;
use App\Models\SlotPriceModel;   // ✅ add price model
use CodeIgniter\RESTful\ResourceController;

class SlotController extends ResourceController
{
    protected $format = 'json';

    public function save()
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
                $data['start_date'],   // REQUIRED
                $data['end_date'],     // REQUIRED
                $data['slots'],
                $data['price']         // ✅ NEW required field
            )
        ) {
            return $this->fail('Invalid input data');
        }

        $scheduleModel = new ScheduleModel();
        $slotModel     = new SlotModel();
        $priceModel    = new SlotPriceModel(); // ✅ price model

        // Generate schedule_id
        $schedule_id = uniqid('sch_');

        // Insert schedule
        $scheduleData = [
            'schedule_id'   => $schedule_id,
            'turf_id'       => $data['turf_id'],
            'sport_id'      => $data['sport_id'],
            'day'           => $data['day'],
            'start_date'    => $data['start_date'],
            'end_date'      => $data['end_date'],
            'start_time'    => $data['start_time'],
            'end_time'      => $data['end_time'],
            'slot_duration' => $data['slot_duration'],
            'status'        => 'Y',
            'is_deleted'    => 'N',
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s')
        ];

        $scheduleModel->insert($scheduleData);

        // Insert slots + prices
        $slots  = [];
        $prices = [];

        foreach ($data['slots'] as $slot) {
            $slotId = uniqid('slt_');

            $slots[] = [
                'slot_id'      => $slotId,
                'schedule_id'  => $schedule_id,
                'turf_id'      => $data['turf_id'],
                'sport_id'     => $data['sport_id'],
                'day'          => $data['day'],
                'start_time'   => $slot['start_time'],
                'end_time'     => $slot['end_time'],
                'active_status'=> 'Y',
                'is_deleted'   => 'N',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s')
            ];

            // ✅ each slot gets the same price
            $prices[] = [
                'price_id'  => uniqid('prc_'),
                'slot_id'   => $slotId,
                'turf_id'   => $data['turf_id'],
                'sport_id'  => $data['sport_id'],
                'price'     => $data['price'],
                'created_at'=> date('Y-m-d H:i:s'),
                'updated_at'=> date('Y-m-d H:i:s')
            ];
        }

        if (!empty($slots)) {
            $slotModel->insertBatch($slots);
            $priceModel->insertBatch($prices); // ✅ save prices too
        }

        return $this->respondCreated([
            'status'   => 'success',
            'schedule' => $scheduleData,
            'slots'    => $slots,
            'prices'   => $prices
        ]);
    }

    public function getByTurfSportDay($turfId = null, $sportId = null, $day = null)
    {
        if (!$turfId || !$sportId || !$day) {
            return $this->fail('Turf ID, Sport ID and Day are required');
        }

        $slotModel = new SlotModel();
        $slots = $slotModel
            ->where('turf_id', $turfId)
            ->where('sport_id', $sportId)
            ->where('day', $day)
            ->where('is_deleted', 'N')
            ->findAll();

        if (empty($slots)) {
            return $this->failNotFound("No slots found for Turf ID: $turfId, Sport ID: $sportId, Day: $day");
        }

        return $this->respond([
            'status'   => true,
            'turf_id'  => $turfId,
            'sport_id' => $sportId,
            'day'      => $day,
            'count'    => count($slots),
            'message'  => 'Slots fetched successfully',
            'data'     => $slots
        ]);
    }

    // Toggle active status of a slot
public function toggleStatus($slotId = null)
{
    $data = $this->request->getJSON(true);

    if (!$slotId || !isset($data['active_status'])) {
        return $this->fail('Slot ID and active_status are required');
    }

    $slotModel = new SlotModel();
    $updated = $slotModel->where('slot_id', $slotId)->set([
        'active_status' => $data['active_status'],
        'updated_at'    => date('Y-m-d H:i:s')
    ])->update();

    if (!$updated) {
        return $this->failNotFound("Slot not found for ID $slotId");
    }

    return $this->respond([
        'status'  => true,
        'message' => "Slot $slotId status updated",
        'data'    => ['slot_id' => $slotId, 'active_status' => $data['active_status']]
    ]);
}

}
