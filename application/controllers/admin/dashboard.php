<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();

		if (!$this->ion_auth->in_group(array('admin','members')))
        {
            $this->session->set_flashdata('message', 'Anda Harus login');
            redirect('auth/login');
        }	
    }

    public function index()
    {
        $data = array('main_content'=>'admin/dashboard', 'title'=>'Admin Dashboard');
        $this->load->view('template', $data);
    }

    


}

/* End of file dashboard.php */
/* Location: ./application/controllers/admin/dashboard.php */