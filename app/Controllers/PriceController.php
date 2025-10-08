<?php
namespace App\Controllers;

use App\Models\PriceModel;
use CodeIgniter\RESTful\ResourceController;

class PriceController extends ResourceController
{
    protected $modelName = PriceModel::class;
    protected $format    = 'json';

    // Create price
    public function create()
    {
        $data = $this->request->getJSON(true);

        if (!$data) {
            return $this->fail('Invalid data');
        }

        // Generate custom ID (PRICE001, PRICE002...)
        $last = $this->model->orderBy('price_id', 'DESC')->first();
        $newId = 'PRICE001';
        if ($last) {
            $num = (int) str_replace('PRICE', '', $last['price_id']);
            $newId = 'PRICE' . str_pad($num + 1, 3, '0', STR_PAD_LEFT);
        }
        $data['price_id'] = $newId;

        if ($this->model->save($data)) {
            return $this->respondCreated([
                'status' => 'success',
                'message' => 'Price added successfully',
                'data' => $data
            ]);
        }

        return $this->failValidationErrors($this->model->errors());
    }

    // Get all prices
    public function index()
    {
        return $this->respond($this->model->findAll());
    }

    // Get price by ID
    public function show($id = null)
    {
        $data = $this->model->find($id);
        if (!$data) return $this->failNotFound('Price not found');
        return $this->respond($data);
    }

    // Update price
    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        if ($this->model->update($id, $data)) {
            return $this->respondUpdated([
                'status' => 'success',
                'message' => 'Price updated successfully',
                'data' => $data
            ]);
        }
        return $this->failValidationErrors($this->model->errors());
    }

    // Delete price
    public function delete($id = null)
    {
        if ($this->model->delete($id)) {
            return $this->respondDeleted(['status' => 'success', 'message' => 'Price deleted']);
        }
        return $this->failNotFound('Price not found');
    }
}
