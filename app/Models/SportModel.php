<?php 
namespace App\Models;

use CodeIgniter\Model;

class SportModel extends Model
{
    protected $table            = 'tbl_sport_master';
    protected $primaryKey       = 'sport_id';
    protected $useAutoIncrement = false;

    protected $returnType       = 'array';
    protected $allowedFields    = [
        'sport_id', 'turf_id', 'sport_name', 
        'description', 'is_active', 'created_by', 'updated_by'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Hooks
    protected $beforeInsert = ['generateSportId', 'uniqueSportName'];

    // ✅ Generate sport_id automatically
    protected function generateSportId(array $data)
    {
        if (!isset($data['data']['sport_id']) || empty($data['data']['sport_id'])) {
            $data['data']['sport_id'] = 'SP' . strtoupper(uniqid());
        }
        return $data;
    }

    // ✅ Ensure unique sport name per turf
    protected function uniqueSportName(array $data)
    {
        if (!isset($data['data']['sport_name']) || !isset($data['data']['turf_id'])) {
            return $data;
        }

        $db = \Config\Database::connect();
        $builder = $db->table($this->table);

        $baseName = $data['data']['sport_name'];
        $turfId   = $data['data']['turf_id'];

        // Find existing sports with same base name for this turf
        $builder->like('sport_name', $baseName, 'after')
                ->where('turf_id', $turfId);

        $results = $builder->get()->getResultArray();

        if (!empty($results)) {
            // Extract suffix numbers
            $numbers = [];
            foreach ($results as $row) {
                if ($row['sport_name'] === $baseName) {
                    $numbers[] = 0;
                } elseif (preg_match('/' . preg_quote($baseName) . '\s+(\d+)$/', $row['sport_name'], $matches)) {
                    $numbers[] = (int)$matches[1];
                }
            }

            $nextNum = max($numbers) + 1;
            $data['data']['sport_name'] = $baseName . ' ' . $nextNum;
        }

        return $data;
    }
}
