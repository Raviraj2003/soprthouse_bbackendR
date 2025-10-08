<?php 
namespace App\Controllers;

use App\Models\TurfOwnerModel;
use CodeIgniter\RESTful\ResourceController;

class TurfOwnerAuth extends ResourceController
{
    protected $format = 'json';

    // 🔹 Register Turf Owner
   public function register()
{
    $rules = [
        'owner_name' => [
            'rules' => 'required|min_length[3]',
            'errors' => [
                'required' => 'Owner name is required',
                'min_length' => 'Owner name must be at least 3 characters long'
            ]
        ],
        'email' => [
            'rules' => 'required|valid_email|is_unique[tbl_turf_owners.email]',
            'errors' => [
                'required' => 'Email is required',
                'valid_email' => 'Please provide a valid email',
                'is_unique' => 'Email already registered'
            ]
        ],
        'phone_no' => [
            'rules' => 'required|min_length[10]|max_length[15]|is_unique[tbl_turf_owners.phone_no]',
            'errors' => [
                'required' => 'Phone number is required',
                'min_length' => 'Phone number must be at least 10 digits',
                'max_length' => 'Phone number must not exceed 15 digits',
                'is_unique' => 'Phone number already registered'
            ]
        ],
        'password' => [
            'rules' => 'required|min_length[6]',
            'errors' => [
                'required' => 'Password is required',
                'min_length' => 'Password must be at least 6 characters long'
            ]
        ]
    ];

    if (!$this->validate($rules)) {
        return $this->respond([
            'status'  => 400,
            'error'   => true,
            'message' => $this->validator->getErrors()
        ], 400);
    }

    $model = new TurfOwnerModel();

    // Generate new unique owner_id
    $lastOwner = $model->orderBy('created_at', 'DESC')->first();
    if ($lastOwner) {
        $lastId = (int) str_replace("OWN", "", $lastOwner['owner_id']); 
        $newId = "OWN" . str_pad($lastId + 1, 4, "0", STR_PAD_LEFT); 
    } else {
        $newId = "OWN0001";
    }

    $data = [
        'owner_id'   => $newId,
        'owner_name' => $this->request->getVar('owner_name'),
        'email'      => $this->request->getVar('email'),
        'phone_no'   => $this->request->getVar('phone_no'),
        'password'   => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
        'is_active'  => 'Y',
        'created_by' => 'self'
    ];

    $model->insert($data);

    return $this->respondCreated([
        'status'   => 201,
        'error'    => false,
        'message'  => 'Turf Owner registered successfully',
        'owner_id' => $newId
    ]);
}

    // 🔹 Login Turf Owner
    public function login()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]'
        ];

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        $model = new TurfOwnerModel();
        $owner = $model->where('email', $this->request->getVar('email'))->first();

        if (!$owner) {
            return $this->failNotFound('Email not registered');
        }

        if (!password_verify($this->request->getVar('password'), $owner['password'])) {
            return $this->fail('Invalid password');
        }

        if ($owner['is_active'] === 'N') {
            return $this->fail('Account is inactive');
        }

        return $this->respond([
            'message' => 'Login successful',
            'owner'   => [
                'owner_id'   => $owner['owner_id'],
                'owner_name' => $owner['owner_name'],
                'email'      => $owner['email'],
                'phone_no'   => $owner['phone_no']
            ]
        ]);
    }
}
