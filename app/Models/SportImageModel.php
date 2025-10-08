<?php
namespace App\Models;

use CodeIgniter\Model;

class SportImageModel extends Model
{
    protected $table = 'tbl_sport_images';
    protected $primaryKey = 'image_id';
    protected $returnType = 'array';

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [
        'sport_id', 'turf_id', 'image_path', 'image_id', 'created_by', 'updated_by'
    ];
}
