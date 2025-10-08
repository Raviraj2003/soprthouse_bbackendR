<?php

namespace App\Models;
use CodeIgniter\Model;

class LocationModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function get_country_name()
    {
        return $this->db->table('countries')->get()->getResult();
    }

    public function get_states_name()
    {
        return $this->db->table('states')->get()->getResult();
    }

    public function get_citys_name()
    {
        return $this->db->table('cities')->get()->getResult();
    }

    public function get_state_name_location($country_id)
{
    return $this->db->table('states')
                    ->where('country_id', $country_id)
                    ->get()
                    ->getResult();
}

public function get_city_name_location($state_id)
{
    return $this->db->table('cities')
                    ->where('state_id', $state_id)
                    ->get()
                    ->getResult();
}

}
