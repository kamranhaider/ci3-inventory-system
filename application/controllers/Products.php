<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Products extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Product_model');
        $this->load->helper(['url','form']);
    }

    public function index()
    {
        $data['products'] = $this->Product_model->all();
        $this->load->view('products/index', $data);
    }

    public function create()
    {
        if ($this->input->post())
        {
            $this->Product_model->create($this->input->post());
            return redirect('products');
        }

        $this->load->view('products/create');
    }
}
