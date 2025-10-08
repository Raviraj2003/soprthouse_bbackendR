<?php
namespace App\Controllers;

use App\Models\BookingModel;
use CodeIgniter\RESTful\ResourceController;

class BookingController extends ResourceController
{
    protected $format = 'json';

    /** 🎟️ Book one or multiple slots (Transactional: All-or-Nothing) */
    public function bookSlot()
    {
        $json = $this->request->getJSON(true);
        $model = new BookingModel();
        $db = \Config\Database::connect();

        // ✅ Required root fields
        $required = ['user_id', 'turf_id', 'booking_date', 'bookings'];
        foreach ($required as $field) {
            if (empty($json[$field])) {
                return $this->failValidationErrors("$field is required");
            }
        }

        $bookings = $json['bookings'];
        if (!is_array($bookings) || count($bookings) === 0) {
            return $this->failValidationErrors("bookings must be a non-empty array");
        }

        $db->transStart();
        $failedSlots = [];

        try {
            foreach ($bookings as $b) {
                // Validate each booking entry
                if (empty($b['slot_id']) || empty($b['sport_id']) || empty($b['price_id'])) {
                    $failedSlots[] = $b['slot_id'] ?? 'unknown';
                    continue;
                }

                // Check if slot already booked
                $exists = $model->where('slot_id', $b['slot_id'])
                    ->where('turf_id', $json['turf_id'])
                    ->where('sport_id', $b['sport_id'])
                    ->where('DATE(booking_date)', date('Y-m-d', strtotime($json['booking_date'])))
                    ->first();

                if ($exists) {
                    $failedSlots[] = $b['slot_id'];
                    continue;
                }

                // Insert booking
                $model->insert([
                    'booking_id'   => $model->generateBookingId(),
                    'user_id'      => $json['user_id'],
                    'turf_id'      => $json['turf_id'],
                    'slot_id'      => $b['slot_id'],
                    'sport_id'     => $b['sport_id'],
                    'price_id'     => $b['price_id'],
                    'booking_date' => $json['booking_date'],
                    'status'       => 'Booked',
                    'is_active'    => 'Y',
                    'created_by'   => $json['user_id'],
                    'updated_by'   => $json['user_id'],
                ]);
            }

            // ❌ Rollback if any failed slot
            if (!empty($failedSlots)) {
                throw new \Exception("Some slots are already booked or invalid: " . implode(', ', $failedSlots));
            }

            $db->transComplete();

            return $this->respond([
                'status'  => true,
                'message' => 'All slots booked successfully',
                'slots'   => array_column($bookings, 'slot_id')
            ]);

        } catch (\Exception $e) {
            $db->transRollback();
            return $this->respond([
                'status'  => false,
                'message' => 'Booking failed',
                'error'   => $e->getMessage(),
                'slots'   => array_column($bookings, 'slot_id')
            ], 400);
        }
    }

    /** 📋 Get all bookings */
    public function index()
    {
        $model = new BookingModel();
        $bookings = $model->findAll();

        return $this->respond([
            'status'  => true,
            'count'   => count($bookings),
            'message' => 'Bookings fetched successfully',
            'data'    => $bookings
        ]);
    }

    /** 🔍 Get booked slots by turf, optional date and sport */
    public function getBookedSlots()
    {
        $turfId      = $this->request->getGet('turf_id');      // required
        $bookingDate = $this->request->getGet('booking_date'); // optional
        $sportId     = $this->request->getGet('sport_id');     // optional

        if (!$turfId) {
            return $this->failValidationErrors("turf_id is required");
        }

        $model = new BookingModel();
        $builder = $model->builder();
        $builder->where('turf_id', $turfId);

        if ($bookingDate) {
            $builder->where('DATE(booking_date)', date('Y-m-d', strtotime($bookingDate)));
        }
        if ($sportId) {
            $builder->where('sport_id', $sportId);
        }

        $bookedSlots = $builder->get()->getResultArray();

        return $this->respond([
            'status'  => true,
            'count'   => count($bookedSlots),
            'message' => 'Booked slots fetched successfully',
            'data'    => $bookedSlots
        ]);
    }
}
