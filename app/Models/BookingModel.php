<?php
namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table            = 'tbl_booking';
    protected $primaryKey       = 'booking_id';
    protected $returnType       = 'array';
    protected $useAutoIncrement = false;

    protected $allowedFields = [
        'booking_id',
        'user_id',
        'turf_id',
        'slot_id',
        'sport_id',
        'price_id',
        'booking_date',
        'status',
        'is_active',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * ✅ Generate a new unique booking ID
     */
    public function generateBookingId()
    {
        $lastBooking = $this->orderBy('booking_id', 'DESC')->first();
        if ($lastBooking) {
            $lastIdNumber = (int) filter_var($lastBooking['booking_id'], FILTER_SANITIZE_NUMBER_INT);
            $newIdNumber  = $lastIdNumber + 1;
            return 'BOOK' . str_pad($newIdNumber, 4, '0', STR_PAD_LEFT);
        } else {
            return 'BOOK0001';
        }
    }
}
