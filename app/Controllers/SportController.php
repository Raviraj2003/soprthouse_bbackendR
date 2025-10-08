<?php
namespace App\Controllers;

use App\Models\SportModel;
use CodeIgniter\RESTful\ResourceController;

class SportController extends ResourceController
{
    protected $modelName = SportModel::class;
    protected $format    = 'json';

    // Get all sports
    public function index()
    {
        return $this->respond($this->model->findAll());
    }

    // Get sport by ID
    public function show($id = null)
    {
        $sport = $this->model->find($id);
        if (!$sport) {
            return $this->failNotFound("Sport not found");
        }
        return $this->respond($sport);
    }

    // Create new sport
    public function create()
    {
        $data = $this->request->getJSON(true);

        if (!$this->model->insert($data)) {
            return $this->failValidationErrors($this->model->errors());
        }

        return $this->respondCreated($data, 'Sport created successfully');
    }

    // Update sport
    public function update($id = null)
    {
        $data = $this->request->getJSON(true);

        if (!$this->model->update($id, $data)) {
            return $this->failValidationErrors($this->model->errors());
        }

        return $this->respond(['message' => 'Sport updated successfully']);
    }

    // Delete sport
    public function delete($id = null)
    {
        if (!$this->model->find($id)) {
            return $this->failNotFound('Sport not found');
        }

        $this->model->delete($id);
        return $this->respondDeleted(['message' => 'Sport deleted successfully']);
    }
    // In SportController.php
public function getTurfs()
{
    $db = \Config\Database::connect();
    $builder = $db->table('tbl_turf_details');
    $builder->select('turf_id, turf_name');
    $query = $builder->get()->getResult();

    return $this->respond($query);
}

// In SportController.php
public function getByTurf($turfId = null)
{
    if (!$turfId) {
        return $this->fail('Turf ID is required');
    }

    $sports = $this->model->where('turf_id', $turfId)->findAll();

    if (empty($sports)) {
        return $this->failNotFound("No sports found for Turf ID: $turfId");
    }

    return $this->respond($sports);
}


}


