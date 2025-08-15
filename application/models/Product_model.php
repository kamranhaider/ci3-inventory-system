<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model
{
    protected $table = 'products';

    public function all()
    {
        return $this->db->order_by('id', 'DESC')
                        ->get($this->table)
                        ->result();
    }

    public function create($data)
    {
        return $this->db->insert($this->table, [
            'name' => $data['name'],
            'sku'  => $data['sku'],
            'qty'  => (int)$data['qty']
        ]);
    }
}
