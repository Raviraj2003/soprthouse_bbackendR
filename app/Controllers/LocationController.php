<?php
namespace App\Controllers;

use App\Models\LocationModel;
use App\Controllers\BaseController;

class LocationController extends BaseController
{
    public function countries()
    {
        $model = new LocationModel();
        return $this->response->setJSON($model->get_country_name());
    }

    public function states()
    {
        $model = new LocationModel();
        return $this->response->setJSON($model->get_states_name());
    }

    public function cities()
    {
        $model = new LocationModel();
        return $this->response->setJSON($model->get_citys_name());
    }

public function statesByCountry()
{
    $json = $this->request->getJSON(true); // true = return array
    $country_id = $json['country_id'] ?? null;

    if (!$country_id) {
        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'country_id is required'
        ])->setStatusCode(400);
    }

    $model = new \App\Models\LocationModel();
    $data = $model->get_state_name_location($country_id);

    return $this->response->setJSON($data);
}

public function citiesByState()
{
    $json = $this->request->getJSON(true);
    $state_id = $json['state_id'] ?? null;

    if (!$state_id) {
        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'state_id is required'
        ])->setStatusCode(400);
    }

    $model = new \App\Models\LocationModel();
    $data = $model->get_city_name_location($state_id);

    return $this->response->setJSON($data);
}



}
