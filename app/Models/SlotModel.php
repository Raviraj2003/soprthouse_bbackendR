<?php
namespace App\Models;

use CodeIgniter\Model;

class SlotModel extends Model
{
    protected $table            = 'tbl_slots';
    protected $primaryKey       = 'slot_id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'slot_id', 'schedule_id', 'turf_id', 'sport_id', 'start_date',   // ✅ add this
        'end_date',     
        'day', 'start_time', 'end_time', 'valid_from',
        'valid_to', 
        'active_status', 'is_deleted', 'created_at', 'updated_at'
    ];
}
