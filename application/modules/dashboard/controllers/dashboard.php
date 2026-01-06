<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('mod_data_badan_usaha');
    }

    /**
     * Main dashboard page
     */
    public function index() {
        $data['title'] = 'Dashboard UMKM';
        $this->load->view('dashboard', $data);
    }

    /**
     * Get DataTables data via AJAX
     */
    public function get_datatables() {
        $params = array();

        // Pagination
        $params['start'] = $this->input->post('start');
        $params['length'] = $this->input->post('length');

        // Search
        $search = $this->input->post('search');
        if (!empty($search['value'])) {
            $params['search'] = $search['value'];
        }

        // Filters
        $params['provinsi'] = $this->input->post('provinsi');
        $params['kabupaten'] = $this->input->post('kabupaten');
        $params['kecamatan'] = $this->input->post('kecamatan');
        $params['kelurahan'] = $this->input->post('kelurahan');
        $params['has_email'] = $this->input->post('has_email');
        $params['has_website'] = $this->input->post('has_website');
        $params['has_phone'] = $this->input->post('has_phone');
        $params['has_coordinate'] = $this->input->post('has_coordinate');

        // Order
        $order = $this->input->post('order');
        if (!empty($order[0]['column'])) {
            $columns = array(
                0 => 'id_data_badan_usaha',
                1 => 'nama_lengkap_perusahaan',
                2 => 'provinsi',
                3 => 'kabupaten',
                4 => 'email',
                5 => 'ponsel'
            );
            $params['order_column'] = $columns[$order[0]['column']];
            $params['order_dir'] = $order[0]['dir'];
        }

        // Get data
        $data = $this->mod_data_badan_usaha->get_datatables($params);
        $total = $this->mod_data_badan_usaha->count_all();
        $filtered = $this->mod_data_badan_usaha->count_filtered($params);

        // Format data for DataTables
        $output = array(
            "draw" => intval($this->input->post('draw')),
            "recordsTotal" => $total,
            "recordsFiltered" => $filtered,
            "data" => array()
        );

        foreach ($data as $row) {
            $output['data'][] = array(
                $row->id_data_badan_usaha,
                $row->nama_lengkap_perusahaan,
                $row->nama_komersil,
                $row->provinsi . ', ' . $row->kabupaten,
                $row->kecamatan . ', ' . $row->kelurahan,
                !empty($row->email) ? '<a href="mailto:'.$row->email.'">'.$row->email.'</a>' : '-',
                !empty($row->ponsel) ? '<a href="tel:'.$row->ponsel.'">'.$row->ponsel.'</a>' : '-',
                '<button class="btn btn-sm btn-info btn-detail" data-id="'.$row->id_data_badan_usaha.'"><i class="fa fa-eye"></i> Detail</button>'
            );
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($output));
    }

    /**
     * Get detail data for modal
     */
    public function get_detail() {
        $id = $this->input->post('id');
        
        if (empty($id)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array('success' => false, 'message' => 'ID tidak valid')));
            return;
        }

        $data = $this->mod_data_badan_usaha->get_detail($id);
        
        if ($data) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array('success' => true, 'data' => $data)));
        } else {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array('success' => false, 'message' => 'Data tidak ditemukan')));
        }
    }

    /**
     * Get statistics for charts
     */
    public function get_statistics() {
        $stats = $this->mod_data_badan_usaha->get_statistics();
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array('success' => true, 'data' => $stats)));
    }

    /**
     * Get locations for cascade dropdown
     */
    public function get_locations() {
        $type = $this->input->post('type');
        $value = $this->input->post('value');
        
        $result = array();
        
        switch ($type) {
            case 'provinsi':
                $result = $this->mod_data_badan_usaha->get_provinces();
                break;
            case 'kabupaten':
                if (!empty($value)) {
                    $result = $this->mod_data_badan_usaha->get_regencies($value);
                }
                break;
            case 'kecamatan':
                if (!empty($value)) {
                    $result = $this->mod_data_badan_usaha->get_districts($value);
                }
                break;
            case 'kelurahan':
                if (!empty($value)) {
                    $result = $this->mod_data_badan_usaha->get_villages($value);
                }
                break;
        }
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array('success' => true, 'data' => $result)));
    }
}

