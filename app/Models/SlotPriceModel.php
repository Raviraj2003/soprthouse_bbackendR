<?php
namespace App\Models;

use CodeIgniter\Model;

class SlotPriceModel extends Model
{
    protected $table            = 'tbl_slot_prices';
    protected $primaryKey       = 'price_id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'price_id', 'slot_id', 'turf_id', 'sport_id', 'price',
        'created_at', 'updated_at'
    ];
}
