<?php
namespace App\Models;

use CodeIgniter\Model;

class TurfModel extends Model
{
    protected $table            = 'tbl_turf_details';
    protected $primaryKey       = 'turf_id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'turf_id',
        'owner_id',
        'turf_name',
        'address',
        'city',
        'state',
        'pincode',
        'map_link',
        'latitude',
        'longitude',
        'opening_time',
        'closing_time',
        'slot_duration',
        'buffer_minutes',
        'amenities',
        'image',
        'created_by',
        'updated_by'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
