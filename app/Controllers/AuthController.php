<?php 
namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\RESTful\ResourceController;

class AuthController extends ResourceController
{
    protected $format = 'json';

    public function auth()
    {
        $rules = [
            'mobile'    => 'required|min_length[10]|max_length[15]',
            'latitude'  => 'required',
            'longitude' => 'required'
        ];

        if (! $this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $userModel = new UserModel();
        $mobile    = $this->request->getVar('mobile');

        // Check if user already exists
        $user = $userModel->where('mobile', $mobile)->first();

        if ($user) {
            // ✅ Existing user → LOGIN
            $userModel->update($user['id'], [
                'latitude'   => $this->request->getVar('latitude'),
                'longitude'  => $this->request->getVar('longitude'),
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => $user['id']   // self id
            ]);

            // Update user data in response
            $user['latitude']   = $this->request->getVar('latitude');
            $user['longitude']  = $this->request->getVar('longitude');
            $user['updated_by'] = $user['id'];

            return $this->respond([
                'status'  => true,
                'mode'    => 'login',
                'message' => 'Login successful',
                'data'    => $user
            ]);
        } else {
            // ✅ New user → REGISTER
            $data = [
                'mobile'     => $mobile,
                'latitude'   => $this->request->getVar('latitude'),
                'longitude'  => $this->request->getVar('longitude'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $userModel->insert($data);
            $newId = $userModel->getInsertID();

            // After insert, set created_by = own id
            $userModel->update($newId, [
                'created_by' => $newId,
                'updated_by' => $newId
            ]);

            $data['id']         = $newId;
            $data['created_by'] = $newId;
            $data['updated_by'] = $newId;

            return $this->respondCreated([
                'status'  => true,
                'mode'    => 'register',
                'message' => 'User registered successfully',
                'data'    => $data
            ]);
        }
    }
}
