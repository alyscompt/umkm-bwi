<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Dashboard extends CI_Controller {

	private $error = array();
    function __construct()
    {
        parent::__construct();
		$this->load->library('form_validation');
		$this->load->model(array('umkm/admin_model','umkm/dashboard_model'));
		
		//$this->load->library('pdf');
		//$this->load->library(array('PHPExcel','PHPExcel/IOFactory','excel_reader'));
		$this->load->helper(array('url','language'));
		//$this->load->library('googlemaps');
		
		if (!$this->ion_auth->logged_in())
        {
            $this->session->set_flashdata('message', 'Anda Harus login');        		
			echo "<script> window.location='".base_url()."'</script> ";			
        }	
	}
	function index() 
	{					
		//$data['statistics'] = $this->dashboard_model->get_statistics();
       // $data['filter_options'] = $this->dashboard_model->get_filter_options();		
		$unit = $this->session->userdata('unit');
		$data['title'] = 'UMKM : Usaha Mikro Kecil dan Menengah';	
		$data['menu'] = 'd_master';
		$data['sub_menu'] = 'umkm_lembaga';	
		$data['skpd'] = $unit;
		$data['nav_admin'] = 'theme/2016/nav_admin';	
		$data['nav_admin_content'] = 'umkm/nav_admin';	
		$data['skpd_nama'] = $this->db->query("select nama_unit from unit_profiles where unit_id = '".$unit."'")->row('nama_unit');
		$data['list_kec'] = $this->admin_model->get_active_table('v_kecamatan','NO_KEC','NAMA_KEC');


$data['content'] = 'umkm/dashboard/dashboard';

$this->load->view('theme/admin', $data);

	}

    public function get_data()
    {
        try {
            // Get DataTables parameters
            $draw = intval($this->input->post('draw'));
            $start = intval($this->input->post('start'));
            $length = intval($this->input->post('length'));
            $search_value = $this->input->post('search');
            $search = isset($search_value['value']) ? $search_value['value'] : '';
            
            // Get order parameters
            $order_data = $this->input->post('order');
            $order_column_index = isset($order_data[0]['column']) ? intval($order_data[0]['column']) : 0;
            $order_dir = isset($order_data[0]['dir']) ? $order_data[0]['dir'] : 'ASC';
            
            // Column mapping
            $columns = array('id', 'nib', 'nama_badan_usaha', 'kategori', 'skala_usaha', 'status_badan_usaha', 'modal_usaha', 'tanggal_beroperasi');
            $order_column = isset($columns[$order_column_index]) ? $columns[$order_column_index] : 'id';
            
            // Get filters
            $filters = array(
                'kategori' => $this->input->post('filter_kategori'),
                'skala_usaha' => $this->input->post('filter_skala'),
                'status_badan_usaha' => $this->input->post('filter_status'),
                'nama_lengkap_perusahaan' => $this->input->post('filter_nama_perusahaan'),
                'tanggal_start' => $this->input->post('filter_tanggal_start'),
                'tanggal_end' => $this->input->post('filter_tanggal_end')
            );
            
            // Get data
            $result = $this->dashboard_model->get_all_data($filters, $start, $length, $order_column, $order_dir, $search);
             // Check for errors in result
            if (isset($result['error'])) {
                throw new Exception($result['error']);
            }
            //echo $this->db->last_query();
            
            // Format data for DataTables
            $data = array();
            if (isset($result['data']) && is_array($result['data'])) {
                foreach ($result['data'] as $row) {
                    $data[] = array(
                        'id' => isset($row->id) ? $row->id : '',
                        'nib' => isset($row->nib) ? $row->nib : '-',
                        'nama_badan_usaha' => isset($row->nama_badan_usaha) && $row->nama_badan_usaha ? $row->nama_badan_usaha : '-',
                        'kategori' => isset($row->kategori) && $row->kategori ? $row->kategori : '-',
                        'skala_usaha' => isset($row->skala_usaha) && $row->skala_usaha ? $row->skala_usaha : '-',
                        'status_badan_usaha' => isset($row->status_badan_usaha) && $row->status_badan_usaha ? $row->status_badan_usaha : '-',
                        'modal_usaha' => isset($row->modal_usaha) && $row->modal_usaha ? number_format($row->modal_usaha, 0, ',', '.') : '0',
                        'tanggal_beroperasi' => isset($row->tanggal_beroperasi) && $row->tanggal_beroperasi ? $row->tanggal_beroperasi : '-',
                        'action' => '<button class="btn btn-sm btn-info btn-detail" data-id="' . (isset($row->id_data_badan_usaha) ? $row->id_data_badan_usaha : '') . '"><i class="fa fa-eye"></i> Detail</button>'
                    );
                }
            }
            
            // Response
            $response = array(
                'draw' => $draw,
                'recordsTotal' => isset($result['total_all']) ? (int)$result['total_all'] : (isset($result['total']) ? (int)$result['total'] : 0),
                'recordsFiltered' => isset($result['total']) ? (int)$result['total'] : 0,
                'data' => $data
            );
            
            $this->output
                ->set_content_type('application/json', 'UTF-8')
                ->set_output(json_encode($response, JSON_UNESCAPED_UNICODE));
                
        } catch (Exception $e) {
            log_message('error', 'Error in get_data: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            
            $draw = intval($this->input->post('draw'));
            $error_response = array(
                'draw' => $draw,
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => array(),
                'error' => 'Terjadi kesalahan saat memuat data: ' . $e->getMessage()
            );
            
            $this->output
                ->set_status_header(500)
                ->set_content_type('application/json', 'UTF-8')
                ->set_output(json_encode($error_response, JSON_UNESCAPED_UNICODE));
        }
    }
    public function get_data_umkm_detail($id=false)
    {
        $data['umkm'] = $this->dashboard_model->get_field_umkm_where(array('27_11_umkm_data_blok_2.id_data_badan_usaha'=>$id));
        $this->load->view('umkm/dashboard/v_detail');
    }
     public function get_detail()
    {
        $id = $this->input->post('id');
        
        if (empty($id)) {
            $response = array('success' => false, 'message' => 'ID tidak valid');
        } else {
            $data = $this->dashboard_model->get_field_umkm_where(array('27_11_umkm_data_blok_2.id_data_badan_usaha'=>$id));
            if ($data) {
                // Convert object to array and ensure all fields are safe
                $safe_data = array(
                    'id' => isset($data->id) ? $data->id : null,
                    'nama_badan_usaha' => isset($data->nama_lengkap_perusahaan) ? $data->nama_lengkap_perusahaan : null,
                    'nib' => isset($data->nib) ? $data->nib : null,
                    'npwp_usaha' => isset($data->npwp_usaha) ? $data->npwp_usaha : null,
                    'kategori' => isset($data->kategori) ? $data->kategori : null,
                    'skala_usaha' => isset($data->skala_usaha) ? $data->skala_usaha : null,
                    'status_badan_usaha' => isset($data->status_badan_usaha) ? $data->status_badan_usaha : null,
                    'modal_usaha' => isset($data->modal_usaha) ? $data->modal_usaha : null,
                    'tanggal_beroperasi' => isset($data->tanggal_beroperasi) ? $data->tanggal_beroperasi : null,
                    'kode_kbli' => isset($data->kode_kbli) ? $data->kode_kbli : null,
                    'kegiatan_utama' => isset($data->kegiatan_utama) ? $data->kegiatan_utama : null,
                    'produk_utama' => isset($data->produk_utama) ? $data->produk_utama : null,
                    'created_at' => isset($data->created_at) ? $data->created_at : null,
                    'updated_at' => isset($data->updated_at) ? $data->updated_at : null,
                    'alamat' => isset($data->alamat) ? $data->alamat : null,
                    'telepon' => isset($data->telepon) ? $data->telepon : null,
                    'email' => isset($data->email) ? $data->email : null
                );
                $response = array('success' => true, 'data' => $safe_data);
            } else {
                $response = array('success' => false, 'message' => 'Data tidak ditemukan');
            }
        }
        
        $this->output
            ->set_content_type('application/json', 'UTF-8')
            ->set_output(json_encode($response, JSON_UNESCAPED_UNICODE));
    }
	public function get_datass()
    {
        // Get DataTables parameters
        $draw = intval($this->input->post('draw'));
        $start = intval($this->input->post('start'));
        $length = intval($this->input->post('length'));
        $search_value = $this->input->post('search');
        $search = isset($search_value['value']) ? $search_value['value'] : '';
        
        // Get order parameters
        $order_data = $this->input->post('order');
        $order_column_index = isset($order_data[0]['column']) ? intval($order_data[0]['column']) : 0;
        $order_dir = isset($order_data[0]['dir']) ? $order_data[0]['dir'] : 'ASC';
        
        // Column mapping
        $columns = array('id', 'nib', 'nama_badan_usaha', 'kategori', 'skala_usaha', 'status_badan_usaha', 'modal_usaha', 'tanggal_beroperasi');
        $order_column = isset($columns[$order_column_index]) ? $columns[$order_column_index] : 'id';
        
        // Get filters
        $filters = array(
            'kategori' => $this->input->post('filter_kategori'),
            'skala_usaha' => $this->input->post('filter_skala'),
            'status_badan_usaha' => $this->input->post('filter_status'),
            'tanggal_start' => $this->input->post('filter_tanggal_start'),
            'tanggal_end' => $this->input->post('filter_tanggal_end')
        );
        
        // Get data
        $result = $this->dashboard_model->get_all_data($filters, $start, $length, $order_column, $order_dir, $search);

        //echo $this->db->last_query();
        
        // Format data for DataTables
        $data = array();
        foreach ($result['data'] as $row) {
            $data[] = array(
                'id' => isset($row->id) ? $row->id : '',
                'nib' => isset($row->nib) ? $row->nib : '-',
                'nama_badan_usaha' => isset($row->nama_badan_usaha) && $row->nama_badan_usaha ? $row->nama_badan_usaha : '-',
                'kategori' => isset($row->kategori) && $row->kategori ? $row->kategori : '-',
                'skala_usaha' => isset($row->skala_usaha) && $row->skala_usaha ? $row->skala_usaha : '-',
                'status_badan_usaha' => isset($row->status_badan_usaha) && $row->status_badan_usaha ? $row->status_badan_usaha : '-',
                'modal_usaha' => isset($row->modal_usaha) && $row->modal_usaha ? number_format($row->modal_usaha, 0, ',', '.') : '0',
                'tanggal_beroperasi' => isset($row->tanggal_beroperasi) && $row->tanggal_beroperasi ? date('d/m/Y', strtotime($row->tanggal_beroperasi)) : '-',
               // 'action' => '<button class="btn btn-sm btn-info btn-detail" data-id="' . (isset($row->id) ? $row->id : '') . '"><i class="fa fa-eye"></i> Detail</button>'
               'action' => '<button class="btn btn-sm btn-info btn-detail" data-id="' . (isset($row->id_data_badan_usaha) ? $row->id_data_badan_usaha : '') . '"><i class="fa fa-eye"></i> Detail</button>'
                    );
        }
        
        // Response
        $response = array(
            'draw' => $draw,
            'recordsTotal' => $result['total'],
            'recordsFiltered' => $result['total'],
            'data' => $data
        );
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }
    public function get_locations()
    {
        $locations = $this->dashboard_model->get_locations_data();
        
        $response = array(
            'success' => true,
            'data' => $locations,
            'total' => count($locations)
        );
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }
     public function get_statistics()
    {
        $statistics = $this->dashboard_model->get_statistics();
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array('success' => true, 'data' => $statistics)));
    }
    /**
     * Get chart data
     */
    public function get_chart_data()
    {
        $chart_type = $this->input->get('type');
        
        if (empty($chart_type)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array('error' => 'Type parameter is required', 'labels' => array(), 'series' => array())));
            return;
        }
        
        try {
            switch ($chart_type) {
                case 'kategori':
                    $data = $this->dashboard_model->get_count_by_kategori();
                    $chart_data = array(
                        'labels' => array(),
                        'series' => array()
                    );
                    
                    // Log for debugging
                    log_message('debug', 'Chart kategori data count: ' . (is_array($data) ? count($data) : 0));
                    
                    if ($data && is_array($data) && count($data) > 0) {
                        foreach ($data as $row) {
                            // Handle both object and array format
                            $kategori = is_object($row) ? $row->kategori : (isset($row['kategori']) ? $row['kategori'] : null);
                            $total = is_object($row) ? $row->total : (isset($row['total']) ? $row['total'] : 0);
                            
                            if (!empty($kategori) && isset($total)) {
                                $chart_data['labels'][] = $kategori;
                                $chart_data['series'][] = (int)$total;
                            }
                        }
                    }
                    
                    // Log result
                    log_message('debug', 'Chart kategori result - labels: ' . count($chart_data['labels']) . ', series: ' . count($chart_data['series']));
                    break;
                    
                case 'skala':
                    $data = $this->dashboard_model->get_count_by_skala();
                    $chart_data = array(
                        'labels' => array(),
                        'series' => array()
                    );
                    
                    // Log for debugging
                    log_message('debug', 'Chart skala data count: ' . (is_array($data) ? count($data) : 0));
                    
                    if ($data && is_array($data) && count($data) > 0) {
                        foreach ($data as $row) {
                            // Handle both object and array format
                            $skala = is_object($row) ? $row->skala_usaha : (isset($row['skala_usaha']) ? $row['skala_usaha'] : null);
                            $total = is_object($row) ? $row->total : (isset($row['total']) ? $row['total'] : 0);
                            
                            if (!empty($skala) && isset($total)) {
                                $chart_data['labels'][] = $skala;
                                $chart_data['series'][] = (int)$total;
                                log_message('debug', 'Added to chart - Skala: ' . $skala . ', Total: ' . $total);
                            }
                        }
                    }
                    
                    // Log result
                    log_message('debug', 'Chart skala result - labels: ' . count($chart_data['labels']) . ', series: ' . count($chart_data['series']));
                    log_message('debug', 'Chart skala labels: ' . json_encode($chart_data['labels']));
                    log_message('debug', 'Chart skala series: ' . json_encode($chart_data['series']));
                    break;
                    
                case 'status':
                    $data = $this->dashboard_model->get_count_by_status();
                    $chart_data = array(
                        'labels' => array(),
                        'series' => array()
                    );
                    if ($data && is_array($data)) {
                        foreach ($data as $row) {
                            if (isset($row->status_badan_usaha) && isset($row->total)) {
                                $chart_data['labels'][] = $row->status_badan_usaha;
                                $chart_data['series'][] = (int)$row->total;
                            }
                        }
                    }
                    break;
                    
                case 'jenis_kelamin':
                    $data = $this->dashboard_model->get_count_by_jenis_kelamin();
                    $chart_data = array(
                        'labels' => array(),
                        'series' => array()
                    );
                    
                    // Log for debugging
                    log_message('debug', 'Chart jenis_kelamin data count: ' . (is_array($data) ? count($data) : 0));
                    
                    if ($data && is_array($data) && count($data) > 0) {
                        foreach ($data as $row) {
                            // Handle both object and array format
                            $jenis_kelamin = is_object($row) ? $row->jenis_kelamin : (isset($row['jenis_kelamin']) ? $row['jenis_kelamin'] : null);
                            $total = is_object($row) ? $row->total : (isset($row['total']) ? $row['total'] : 0);
                            
                            // Normalize jenis kelamin values
                            if (!empty($jenis_kelamin) && isset($total)) {
                                // Convert to standard format
                                $label = strtolower(trim($jenis_kelamin));
                                if ($label == 'l' || $label == 'laki-laki' || $label == 'laki laki') {
                                    $label = 'Laki-laki';
                                } elseif ($label == 'p' || $label == 'perempuan') {
                                    $label = 'Perempuan';
                                } else {
                                    $label = ucfirst($jenis_kelamin);
                                }
                                
                                $chart_data['labels'][] = $label;
                                $chart_data['series'][] = (int)$total;
                            }
                        }
                    }
                    
                    // Log result
                    log_message('debug', 'Chart jenis_kelamin result - labels: ' . count($chart_data['labels']) . ', series: ' . count($chart_data['series']));
                    break;
                    
                default:
                    $chart_data = array('labels' => array(), 'series' => array(), 'error' => 'Invalid chart type');
            }
        } catch (Exception $e) {
            $chart_data = array(
                'labels' => array(),
                'series' => array(),
                'error' => $e->getMessage()
            );
        }
        
        $this->output
            ->set_content_type('application/json', 'UTF-8')
            ->set_output(json_encode($chart_data, JSON_UNESCAPED_UNICODE));
    }

    /**
     * Get detail by ID for modal
     */
    public function get_details()
    {
        $id = $this->input->post('id');
        
        if (empty($id)) {
            $response = array('success' => false, 'message' => 'ID tidak valid');
        } else {
            $data = $this->dashboard_model->get_detail_by_id($id);
            if ($data) {
                // Convert object to array and ensure all fields are safe
                $safe_data = array(
                    'id' => isset($data->id) ? $data->id : null,
                    'nama_badan_usaha' => isset($data->nama_badan_usaha) ? $data->nama_badan_usaha : null,
                    'nib' => isset($data->nib) ? $data->nib : null,
                    'npwp_usaha' => isset($data->npwp_usaha) ? $data->npwp_usaha : null,
                    'kategori' => isset($data->kategori) ? $data->kategori : null,
                    'skala_usaha' => isset($data->skala_usaha) ? $data->skala_usaha : null,
                    'status_badan_usaha' => isset($data->status_badan_usaha) ? $data->status_badan_usaha : null,
                    'modal_usaha' => isset($data->modal_usaha) ? $data->modal_usaha : null,
                    'tanggal_beroperasi' => isset($data->tanggal_beroperasi) ? $data->tanggal_beroperasi : null,
                    'kode_kbli' => isset($data->kode_kbli) ? $data->kode_kbli : null,
                    'kegiatan_utama' => isset($data->kegiatan_utama) ? $data->kegiatan_utama : null,
                    'produk_utama' => isset($data->produk_utama) ? $data->produk_utama : null,
                    'created_at' => isset($data->created_at) ? $data->created_at : null,
                    'updated_at' => isset($data->updated_at) ? $data->updated_at : null,
                    'alamat' => isset($data->alamat) ? $data->alamat : null,
                    'telepon' => isset($data->telepon) ? $data->telepon : null,
                    'email' => isset($data->email) ? $data->email : null
                );
                $response = array('success' => true, 'data' => $safe_data);
            } else {
                $response = array('success' => false, 'message' => 'Data tidak ditemukan');
            }
        }
        
        $this->output
            ->set_content_type('application/json', 'UTF-8')
            ->set_output(json_encode($response, JSON_UNESCAPED_UNICODE));
    }
}?>