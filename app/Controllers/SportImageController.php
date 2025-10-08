<?php
namespace App\Controllers;

use App\Models\SportImageModel;
use App\Models\SportModel;
use CodeIgniter\RESTful\ResourceController;

class SportImageController extends ResourceController
{
    protected $format = 'json';

    private function generateImageId()
    {
        return 'SPIMG' . strtoupper(substr(uniqid(), -6));
    }

    private function formatImageData($image)
    {
        if (!$image) return null;
        $image['image_url'] = base_url('uploads/sports/' . $image['image_path']);
        return $image;
    }

    // GET images by turf_id and sport_id
    public function getByTurfAndSport($turf_id, $sport_id)
    {
        $model = new SportImageModel();
        $data = $model->where('turf_id', $turf_id)
                      ->where('sport_id', $sport_id)
                      ->findAll();

        $data = array_map(fn($row) => $this->formatImageData($row), $data);
        return $this->respond($data);
    }

    // UPLOAD multiple images
    public function upload($turf_id, $sport_id)
    {
        $files = $this->request->getFiles();
        $sportImageModel = new SportImageModel();
        $sportModel = new SportModel  ();
        $uploaded = [];

        // Ensure sport exists
        if (!$sportModel->find($sport_id)) {
            return $this->fail("Sport ID $sport_id does not exist in tbl_sport_master");
        }

        if (isset($files['images'])) {
            foreach ($files['images'] as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move('./uploads/sports/', $newName);

                    $id = $sportImageModel->insert([
                        'sport_id'   => $sport_id,
                        'turf_id'    => $turf_id,
                        'image_path' => $newName,
                        'image_id'   => $this->generateImageId(),
                        'created_by' => 'admin',
                        'updated_by' => 'admin'
                    ]);

                    $uploaded[] = $this->formatImageData($sportImageModel->find($id));
                }
            }
        }

        if (empty($uploaded)) {
            return $this->fail('No valid images uploaded');
        }

        return $this->respondCreated([
            'status'  => 'success',
            'message' => 'Images uploaded successfully',
            'data'    => $uploaded
        ]);
    }

    // DELETE single image

public function delete($id = null)
{
    $model = new SportImageModel();
    $image = $model->find($id);
    if (!$image) return $this->failNotFound('Image not found');

    $filePath = './uploads/sports/' . $image['image_path'];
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
