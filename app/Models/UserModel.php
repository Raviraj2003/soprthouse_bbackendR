<?php 
namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'tbl_users';       // your table name
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'mobile',
        'latitude',
        'longitude'
    ];

    // optional - auto return arrays
    protected $returnType = 'array';
    protected $useTimestamps = false; // set true if you add created_at, updated_at fields
}
