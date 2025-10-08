<?php
namespace App\Controllers;

use App\Models\SlotPriceModel;
use CodeIgniter\RESTful\ResourceController;

class SlotPriceController extends ResourceController
{
    protected $format = 'json';

    // Save multiple prices
    public function savePrices()
    {
        $data = $this->request->getJSON(true);

        if (!isset($data['turf_id'], $data['sport_id'], $data['prices']) || !is_array($data['prices'])) {
            return $this->fail('Invalid input');
        }

        $priceModel = new SlotPriceModel();
        $prices = [];

        foreach ($data['prices'] as $p) {
            if (!isset($p['slot_id'], $p['price'])) continue;

            $prices[] = [
                'price_id'  => uniqid('prc_'),
                'slot_id'   => $p['slot_id'],
                'turf_id'   => $data['turf_id'],
                'sport_id'  => $data['sport_id'],
                'price'     => $p['price'],
                'created_at'=> date('Y-m-d H:i:s'),
                'updated_at'=> date('Y-m-d H:i:s'),
            ];
        }

        if (!empty($prices)) {
            $priceModel->insertBatch($prices);
        }

        return $this->respondCreated([
            'message' => 'Slot prices saved',
            'data'    => $prices
        ]);
    }

    // Update single slot price
    public function updatePrice($slotId = null)
    {
        $data = $this->request->getJSON(true);

        if (!$slotId || !isset($data['price'])) {
            return $this->fail('Slot ID and price required');
        }

        $priceModel = new SlotPriceModel();
        $updated = $priceModel->where('slot_id', $slotId)->set([
            'price'      => $data['price'],
            'updated_at' => date('Y-m-d H:i:s')
        ])->update();

        if (!$updated) {
            return $this->failNotFound("Slot price not found for $slotId");
        }

        return $this->respond(['message' => "Price updated for slot $slotId"]);
    }

    // Get all prices for a turf + sport
    public function getPrices($turfId = null, $sportId = null)
    {
        if (!$turfId || !$sportId) {
            return $this->fail('Turf ID and Sport ID required');
        }

        $priceModel = new SlotPriceModel();
        $prices = $priceModel
            ->where('turf_id', $turfId)
            ->where('sport_id', $sportId)
            ->findAll();

        return $this->respond([
            'count' => count($prices),
            'data'  => $prices
        ]);
    }

    // Get price by slot ID
public function getPriceBySlot($slotId = null)
{
    if (!$slotId) {
        return $this->fail('Slot ID required');
    }

    $priceModel = new SlotPriceModel();
    $price = $priceModel->where('slot_id', $slotId)->first();

    if (!$price) {
        return $this->failNotFound("No price found for slot ID $slotId");
    }

    return $this->respond([
        'message' => 'Slot price found',
        'data'    => $price
    ]);
}

}
