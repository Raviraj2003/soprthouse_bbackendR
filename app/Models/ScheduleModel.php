<?php
namespace App\Models;

use CodeIgniter\Model;

class ScheduleModel extends Model
{
    protected $table            = 'tbl_schedule';
    protected $primaryKey       = 'schedule_id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'schedule_id', 'turf_id', 'sport_id', 'start_date',
        'end_date',      'day', 
        'start_time', 'end_time', 'slot_duration', 
        'status', 'is_deleted', 'created_at', 'updated_at'
    ];
}
