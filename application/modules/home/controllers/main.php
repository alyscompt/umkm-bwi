<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class Main extends CI_Controller {

	private $error = array();
    function __construct()
    {
        parent::__construct();
		$this->load->library('form_validation');
		$this->load->model('home/home_model');
		$this->load->helper(array('url'));
	}
	
	public function index()
	{
		$data['title'] = 'UMKM : Usaha Mikro Kecil dan Menengah';	
		
		if ($this->ion_auth->logged_in())
        {	
			$unit = $this->session->userdata('unit');
			$data['skpd'] = $unit;
			$data['skpd_nama'] = $this->db->query("select nama_unit from unit_profiles where unit_id = '".$unit."'")->row('nama_unit');
			$data['nav_admin'] = 'theme/2016/nav_admin';	
			$data['nav_admin_content'] = 'umkm/nav_admin';			
			$data['content'] = 'umkm/admin/v_index';				
			$this->load->view('theme/umkm', isset($data) ? $data : NULL);


		}
		else
		{			
			
			$data['navbar'] = 'theme/2016/navigation';
			$data['slide'] = 'theme/2016/slide';
			$data['news_kab'] = 'theme/2016/v_news_kab';			
			$data['content'] = 'home/user/v_index';
			$this->load->view('theme/2016', isset($data) ? $data : NULL);
		}		
	}
	public function baru()
	{
		$data['title'] = 'UMKM : Usaha Mikro Kecil dan Menengah';	
		
		if ($this->ion_auth->logged_in())
        {	
			// $unit = $this->session->userdata('unit');
			// $data['skpd'] = $unit;
			// $data['skpd_nama'] = $this->db->query("select nama_unit from unit_profiles where unit_id = '".$unit."'")->row('nama_unit');
			// $data['count'] = $this->home_model->countUmkm();
			// $data['list_kbli'] = $this->home_model->listKBLI();
			// $data['toplist'] = $this->home_model->topList(5);

			// $data['nav_admin'] = 'theme/2016/nav_admin';	
			// $data['nav_admin_content'] = 'umkm/nav_admin';			
			// $data['content'] = 'umkm/admin/v_index';				
			// $this->load->view('theme/umkm', isset($data) ? $data : NULL);

			redirect('umkm/dashboard');
		}
		else
		{				
			$data['navbar'] = 'theme/2017/navigation';
			$data['slide'] = 'theme/2017/slide';					
			$data['content'] = 'home/user/v_2017';
			$this->load->view('theme/2017', isset($data) ? $data : NULL);
		}		
	}

	public function sebaranUmkm($id=null){

		$data = $this->home_model->dataSebaran($id);

		header('Content-Type: application/json');
		echo json_encode([
			"status" => true,
			"message" => "Data sebaran UMKM",
			"data" => $data
		]);


	}
	
	public function umkm()
	{
		
		$data['title'] = 'UMKM : Usaha Mikro Kecil dan Menengah';	
		
		if ($this->ion_auth->logged_in())
        {	
			$unit = $this->session->userdata('unit');
			$data['skpd'] = $unit;
			$data['skpd_nama'] = $this->db->query("select nama_unit from unit_profiles where unit_id = '".$unit."'")->row('nama_unit');
			$data['nav_admin'] = 'theme/2016/nav_admin';	
			$data['nav_admin_content'] = 'umkm/nav_admin';			
			$data['content'] = 'umkm/admin/v_index';				
			$this->load->view('theme/umkm', isset($data) ? $data : NULL);
		}
		else
		{			
			
			$data['title'] = 'UMKM : Usaha Mikro Kecil dan Menengah';		
			$data['list_kec'] = $this->home_model->get_active_table('wilayah','kode','nama_wilayah');			
			$data['navbar'] = 'theme/2017/navigation';
			//$data['slide'] = 'theme/2017/slide';					
			$data['content'] = 'home/user/v_umkm';
			$this->load->view('theme/2017', isset($data) ? $data : NULL);
		
		}		
	}
	public function umkm_list()
	{		
			$this->limit = '10';
			$where = array();
			$like = array();		
			
			
			$offset = '0';
			$page = '1';		
			
			if (isset($_POST['limit']) && $_POST['limit'] != NULL)
			{
					$this->limit = $_POST['limit'];			
			}
			
			if (isset($_POST['nama']) && $_POST['nama'] != NULL)
			{
				$like = array('UMKM_3510.nama_usaha'=> $_POST['nama']);	
			}
				
			if (isset($_POST['page']) && $_POST['page'] != NULL) {
					$page = $_POST['page'];
					$pageof = $_POST['page']-1;
					$offset = $pageof * $this->limit;
			}	
			
				$data['total'] =  $this->home_model->ms_list('UMKM_3510',$where,$like,'UMKM_3510.ID')->num_rows();
				$this->db->limit($this->limit, $offset);
				$data['list'] = $this->home_model->ms_list('UMKM_3510',$where,$like,'UMKM_3510.ID')->result();			
				$data['page'] =  $page;
				$data['offset'] =  $offset;
				$data['limit'] =  $this->limit;
				$this->load->view('home/user/v_umkm_list',  $data);	
	}
	public function kirimwa()
	{		
		$this->fungsi->wa_info('+6285236663978','CEK INFO WA');	
		
		//$data['isi'] = 'admin/kirimwa';				
		//$this->load->view('template/alys_main',$data);
		redirect("home/main", 'refresh');
	}
	}?>
