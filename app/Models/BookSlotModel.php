<?php
namespace App\Models;

use CodeIgniter\Model;

class BookSlotModel extends Model
{
    protected $table = 'tbl_book_slots';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';

    protected $allowedFields = [
        'booking_id', 'slot_id', 'selected_date', 'created_at'
    ];
}
