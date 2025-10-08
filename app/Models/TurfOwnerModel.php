<?php 
namespace App\Models;

use CodeIgniter\Model;

class TurfOwnerModel extends Model
{
    protected $table            = 'tbl_turf_owners';
    protected $primaryKey       = 'owner_id';
    protected $allowedFields    = [
        'owner_id',
        'owner_name',
        'email',
        'phone_no',
        'password',
        'is_active',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by'
    ];

    protected $useTimestamps = true; 
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
