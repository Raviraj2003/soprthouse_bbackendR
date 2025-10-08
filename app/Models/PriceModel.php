<?php 
namespace App\Models;

use CodeIgniter\Model;

class PriceModel extends Model
{
    protected $table            = 'tbl_price_master';
    protected $primaryKey       = 'price_id';
      protected $useAutoIncrement = false;  // important for custom IDs
    protected $allowedFields    = [
        'price_id',
        'turf_id',
        'sport_id',
        'price_per_hour',
        'currency',
        'is_active',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by'
    ];

    protected $useTimestamps = true; 
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
