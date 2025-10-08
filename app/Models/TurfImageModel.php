<?php
namespace App\Models;

use CodeIgniter\Model;

class TurfImageModel extends Model
{
    protected $table = 'tbl_turf_images';
    protected $primaryKey = 'image_id';
    protected $returnType = 'array';

    // Auto insert/update timestamps
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [
        'turf_id', 'image', 'created_by', 'updated_by'
    ];
}
