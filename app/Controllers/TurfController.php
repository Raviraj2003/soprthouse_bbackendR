<?php

namespace App\Controllers;

use App\Models\TurfModel;
use CodeIgniter\RESTful\ResourceController;

class TurfController extends ResourceController
{
    protected $format = 'json';

    /** ✅ Create new turf */
    public function create()
    {
        $rules = [
            'owner_id'       => 'required',
            'turf_name'      => 'required|min_length[3]',
            'address'        => 'required',
            'city'           => 'required',
            'state'          => 'required',
            'pincode'        => 'required',
            'map_link'       => 'permit_empty|valid_url',
            'opening_time'   => 'required',
            'closing_time'   => 'required',
            'image'          => 'uploaded[image]|max_size[image,2048]|is_image[image]'
        ];

        if (! $this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        // ✅ Handle image upload
        $image = $this->request->getFile('image');
        $imageName = null;
        if ($image && $image->isValid() && ! $image->hasMoved()) {
            $imageName = $image->getRandomName();
            $image->move(FCPATH . 'uploads/turf/', $imageName);
        }

        $model = new TurfModel();

        // ✅ Generate sequential turf_id
        $lastTurf = $model->orderBy('turf_id', 'DESC')->first();
        if ($lastTurf) {
            $lastIdNumber = (int) filter_var($lastTurf['turf_id'], FILTER_SANITIZE_NUMBER_INT);
            $newIdNumber = $lastIdNumber + 1;
            $turfId = 'TURF' . str_pad($newIdNumber, 3, '0', STR_PAD_LEFT);
        } else {
            $turfId = 'TURF001';
        }

        // ✅ Extract latitude & longitude from Google Maps link
        $mapLink = $this->request->getVar('map_link');
        $latitude = null;
        $longitude = null;
        if ($mapLink) {
            if (preg_match('/[?&]q=(-?\d+\.\d+),(-?\d+\.\d+)/', $mapLink, $matches)) {
                $latitude = $matches[1];
                $longitude = $matches[2];
            } elseif (preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $mapLink, $matches)) {
                $latitude = $matches[1];
                $longitude = $matches[2];
            }
        }

        $data = [
            'turf_id'       => $turfId,
            'owner_id'      => $this->request->getVar('owner_id'),
            'turf_name'     => $this->request->getVar('turf_name'),
            'address'       => $this->request->getVar('address'),
            'city'          => $this->request->getVar('city'),
            'state'         => $this->request->getVar('state'),
            'pincode'       => $this->request->getVar('pincode'),
            'map_link'      => $mapLink,
            'latitude'      => $latitude,
            'longitude'     => $longitude,
            'opening_time'  => $this->request->getVar('opening_time'),
            'closing_time'  => $this->request->getVar('closing_time'),
            'amenities'     => json_encode($this->request->getVar('amenities') ?? []),
            'image'         => $imageName,
            'created_by'    => $this->request->getVar('owner_id'),
            'updated_by'    => $this->request->getVar('owner_id'),
        ];

        $model->insert($data);

        $data['image_url'] = $imageName ? base_url('uploads/turf/' . $imageName) : null;

        return $this->respondCreated([
            'message' => 'Turf created successfully',
            'data'    => $data
        ]);
    }

    /** ✅ Update turf */
    public function update($id = null)
{
    $model = new TurfModel();
    $turf  = $model->find($id);

    if (!$turf) return $this->failNotFound("Turf not found");

    // Get JSON payload or fallback to form data
    $data = $this->request->getJSON(true);
    if (!$data) {
        $data = $this->request->getVar();
    }

    // Only include allowed fields
    $fields = ['turf_name','address','city','state','pincode','map_link','opening_time','closing_time','amenities'];
    $updateData = [];
    foreach ($fields as $field) {
        if (isset($data[$field])) $updateData[$field] = $data[$field];
    }

    $updateData['updated_by'] = $data['owner_id'] ?? $turf['owner_id'];

    if (!$model->update($id, $updateData)) {
        return $this->failValidationErrors($model->errors());
    }

    return $this->respond([
        'status' => true,
        'message' => 'Turf updated successfully',
        'data' => $model->find($id)
    ]);
}


    /** ✅ Get all turfs */
public function index()
{
    $model = new TurfModel();
    $turfs = $model->findAll();

    if (!$turfs) {
        return $this->respond([
            'status'  => false,
            'message' => 'No turfs found',
            'data'    => []
        ], 404);
    }

    // Add full image URL
    foreach ($turfs as &$row) {
        $row['image_url'] = $row['image']
            ? base_url('uploads/turf/' . $row['image'])
            : null;

        // Convert amenities JSON back to array
        if (!empty($row['amenities'])) {
            $row['amenities'] = json_decode($row['amenities'], true);
        }
    }

    return $this->respond([
        'status'  => true,
        'count'   => count($turfs),
        'message' => 'Turfs fetched successfully',
        'data'    => $turfs
    ]);
}


/** ✅ Get single turf by ID */
public function show($id = null)
{
    $model = new \App\Models\TurfModel();
    $turf = $model->find($id);

    if (!$turf) {
        return $this->failNotFound("Turf not found");
    }

    // Add image URL
    $turf['image_url'] = $turf['image']
        ? base_url('uploads/turf/' . $turf['image'])
        : null;

    // Decode amenities JSON
    if (!empty($turf['amenities'])) {
        $turf['amenities'] = json_decode($turf['amenities'], true);
    }

    return $this->respond([
        'status'  => true,
        'message' => 'Turf fetched successfully',
        'data'    => $turf
    ]);
}

    /** ✅ Get all turfs by owner */
    public function byOwner()
    {
        $json = $this->request->getJSON(true);
        $owner_id = $json['owner_id'] ?? null;

        if (!$owner_id) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'owner_id is required'
            ])->setStatusCode(400);
        }

        $model = new TurfModel();
        $data = $model->where('owner_id', $owner_id)->findAll();

        foreach ($data as &$row) {
            $row['image_url'] = $row['image']
                ? base_url('uploads/turf/' . $row['image'])
                : null;
        }

        return $this->response->setJSON([
            'status'   => true,
            'owner_id' => $owner_id,
            'message'  => count($data) ? 'Turfs fetched successfully' : 'No turfs found',
            'data'     => $data
        ]);
    }

    /** ✅ Get turfs by city and state */
public function byLocation()
{
    $json = $this->request->getJSON(true);

    $city  = $json['city']  ?? null;
    $state = $json['state'] ?? null;

    if (!$city || !$state) {
        return $this->response->setJSON([
            'status'  => false,
            'message' => 'city and state are required'
        ])->setStatusCode(400);
    }

    $model = new \App\Models\TurfModel();
    $turfs = $model->where('city', $city)
                   ->where('state', $state)
                   ->findAll();

    if (!$turfs) {
        return $this->respond([
            'status'  => false,
            'message' => 'No turfs found for the given city and state',
            'data'    => []
        ], 404);
    }

    foreach ($turfs as &$row) {
        $row['image_url'] = $row['image']
            ? base_url('uploads/turf/' . $row['image'])
            : null;

        if (!empty($row['amenities'])) {
            $row['amenities'] = json_decode($row['amenities'], true);
        }
    }

    return $this->respond([
        'status'  => true,
        'count'   => count($turfs),
        'message' => 'Turfs fetched successfully',
        'data'    => $turfs
    ]);
}


/** ✅ Delete a turf by ID */
public function delete($id = null)
{
    $model = new TurfModel();
    $turf = $model->find($id);

    if (!$turf) {
        return $this->failNotFound("Turf not found");
    }

    // Delete turf image from server if exists
    if (!empty($turf['image'])) {
        $imagePath = FCPATH . 'uploads/turf/' . $turf['image'];
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }

    // Delete turf record from database
    if ($model->delete($id)) {
        return $this->respondDeleted([
            'status'  => true,
            'message' => 'Turf deleted successfully',
            'data'    => $turf
        ]);
    } else {
        return $this->failServerError('Failed to delete turf');
    }
}



}
