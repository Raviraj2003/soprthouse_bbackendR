<?php
namespace App\Controllers;

use App\Models\TurfImageModel;
use CodeIgniter\RESTful\ResourceController;

class TurfImageController extends ResourceController
{
    protected $format = 'json';

    // helper to append full image url
    private function formatImageData($image)
    {
        if (!$image) return null;
        $image['image_url'] = base_url('uploads/turfs/' . $image['image']);
        return $image;
    }

    // GET all images or images by turf_id
    public function index($turf_id = null)
    {
        $model = new TurfImageModel();
        $data = $turf_id ? $model->where('turf_id', $turf_id)->findAll() : $model->findAll();

        $data = array_map(function ($row) {
            return $this->formatImageData($row);
        }, $data);

        return $this->respond($data);
    }

    // GET single image
    public function show($id = null)
    {
        $model = new TurfImageModel();
        $data = $model->find($id);

        if ($data) {
            return $this->respond($this->formatImageData($data));
        }

        return $this->failNotFound('Image not found');
    }

    // UPLOAD multiple images
    public function upload($turf_id)
    {
        $files = $this->request->getFiles();
        $imageModel = new TurfImageModel();
        $uploaded = [];

        if (isset($files['images'])) {
            foreach ($files['images'] as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move('./uploads/turfs/', $newName);

                    $id = $imageModel->insert([
                        'turf_id'    => $turf_id,
                        'image'      => $newName,
                        'created_by' => '1',
                        'updated_by' => '1'
                    ]);

                    $uploaded[] = $this->formatImageData($imageModel->find($id));
                }
            }
        }

        return $this->respondCreated([
            'status'  => 'success',
            'message' => 'Images uploaded successfully',
            'data'    => $uploaded
        ]);
    }

    // ADD more images (insert new records)
    public function update($turf_id = null)
    {
        $files = $this->request->getFiles();
        $imageModel = new TurfImageModel();
        $uploaded = [];

        if (isset($files['images'])) {
            foreach ($files['images'] as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move('./uploads/turfs/', $newName);

                    $id = $imageModel->insert([
                        'turf_id'    => $turf_id,
                        'image'      => $newName,
                        'created_by' => '1',
                        'updated_by' => '1'
                    ]);

                    $uploaded[] = $this->formatImageData($imageModel->find($id));
                }
            }
        }

        if (empty($uploaded)) {
            return $this->fail('No valid images uploaded');
        }

        return $this->respond([
            'status'  => 'success',
            'message' => 'Images updated successfully',
            'data'    => $uploaded
        ]);
    }

    // DELETE single image
    public function delete($id = null)
    {
        $model = new TurfImageModel();
        $image = $model->find($id);
        if (!$image) return $this->failNotFound('Image not found');

        $filePath = './uploads/turfs/' . $image['image'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        $model->delete($id);

        return $this->respondDeleted([
            'status'  => 'success',
            'message' => 'Image deleted successfully'
        ]);
    }
}
