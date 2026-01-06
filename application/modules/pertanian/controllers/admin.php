<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Admin extends CI_Controller {

	private $error = array();
    function __construct()
    {
        parent::__construct();
		$this->load->library('form_validation');
		$this->load->model('pertanian/admin_model');
		
		$this->load->library('pdf');
		$this->load->library(array('PHPExcel','PHPExcel/IOFactory','excel_reader'));
		$this->load->helper(array('url','language'));
		
		if (!$this->ion_auth->logged_in())
        {
            $this->session->set_flashdata('message', 'Anda Harus login');        		
			echo "<script> window.location='".base_url()."'</script> ";			
        }	
	}	
	
	public function index()
	{	
		$data['title'] = 'TPID : Tim Pengendali Inflasi Daerah Kabupaten Banyuwangi';	
		$data['menu'] = 'home';						
		$unit = $this->session->userdata('unit');
		$data['skpd'] = $unit;
		$data['nav_admin'] = 'pertanian/nav_admin';	
		$data['skpd_nama'] = $this->db->query("select nama_unit from unit_profiles where unit_id = '".$unit."'")->row('nama_unit');
		$data['main_content'] = 'pertanian/admin/v_index';
		$this->load->view('theme/ekonomi', isset($data) ? $data : NULL);
	}
	
	
	function produksi()
	{			
		$unit = $this->session->userdata('unit');
		$data['title'] = 'TPID : Tim Pengendali Inflasi Daerah Kabupaten Banyuwangi';	
		$data['menu'] = 'd_master';
		$data['sub_menu'] = 'm_produksi';	
		$data['skpd'] = $unit;
		$data['nav_admin'] = 'pertanian/nav_admin';	
		$data['skpd_nama'] = $this->db->query("select nama_unit from unit_profiles where unit_id = '".$unit."'")->row('nama_unit');
		$data['main_content'] = 'pertanian/master/v_produksi';
		$this->load->view('theme/ekonomi', isset($data) ? $data : NULL);
	}
	
	function produksi_list()
	{
			$unit = $this->session->userdata('unit');		
			$this->limit = '10';			
			$like = array();
			$where = array();	
			$offset = '0';
			$page = '1';			
			if (isset($_POST['limit']) && $_POST['limit'] != NULL)
			{
					$this->limit = $_POST['limit'];			
			}
			if (isset($_POST['page']) && $_POST['page'] != NULL) {
					$page = $_POST['page'];
					$pageof = $_POST['page']-1;
					$offset = $pageof * $this->limit;
			}			
				$data['total'] =  $this->admin_model->ms_list('master_produksi',array('skpd_unit'=>$unit),$like,'ID')->num_rows();
				$this->db->limit($this->limit, $offset);
				$data['list'] = $this->admin_model->ms_list('master_produksi',array('skpd_unit'=>$unit),$like,'ID')->result();			
				$data['page'] =  $page;
				$data['offset'] =  $offset;
				$data['limit'] =  $this->limit;
				$this->load->view('pertanian/master/v_produksi_list',  $data);	
	}
	public function form($id=false)
	{			
			$unit = $this->session->userdata('unit');
				
			$this->form_validation->set_rules('KET', 'Keterangan', 'required');
				if($id)
				{
					$data['produksi_id'] = $this->admin_model->set_table_id('master_produksi','ID',array('ID'=>$id))->row();							
				}
				else
				{
					$data['produksi_id'] = $this->admin_model->get_field('master_produksi');					
				}		
			$data['message'] = validation_errors();
			if ($this->form_validation->run() === FALSE)
			{					
				$data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');						
				
				$data['title'] = 'TPID : Tim Pengendali Inflasi Daerah Kabupaten Banyuwangi';	
				$data['menu'] = 'd_master';
				$data['sub_menu'] = 'm_produksi';	
				$data['skpd'] = $unit;
				$data['nav_admin'] = 'pertanian/nav_admin';	
				$data['skpd_nama'] = $this->db->query("select nama_unit from unit_profiles where unit_id = '".$unit."'")->row('nama_unit');
				$data['main_content'] = 'pertanian/master/v_form_produksi';
				$this->load->view('theme/ekonomi', isset($data) ? $data : NULL);		
			}
			else
			{
				$kirim['KET'] = $this->input->post('KET');
				$kirim['skpd_unit'] = $unit;
					
			
				if ($id)
				{										
					$this->db->where('ID',$id);
					$this->db->update('master_produksi', $kirim);
					$this->session->set_flashdata('message', 'Okey, Data Sudah Ter Update');	
				}
				else
				{		
					$max_kode_prod = $this->admin_model->max_kode_produksi('master_produksi','KODE_PROD','skpd_unit',$unit);					
					$kirim['KODE_PROD'] = $max_kode_prod.''.$unit;									
					$this->db->insert('master_produksi', $kirim);	
					$this->session->set_flashdata('message', 'Okey, Data Sudah Tersimpan');		
					
				}					
				redirect ('pertanian/admin/produksi/','refresh');						
			}		
		
	}
	public function del_ms($id=false)
	{					
			if($id)
			{			
				$this->db->delete('master_produksi',array('ID'=>$id));
				$this->session->set_flashdata('message', 'Okey, Data Berhasil Dihapus.....');			
				redirect ('pertanian/admin/produksi/','refresh');			
			}
			else
			{					
				echo "<script>
				alert('ALSERT');
				window.location.href='pertanian/admin/produksi';
				</script>";
			}			
	}	
	
	/// SUB KOMUDITI
	function komoditas()
	{	
		$unit = $this->session->userdata('unit');
		$data['title'] = 'TPID : Tim Pengendali Inflasi Daerah Kabupaten Banyuwangi';	
		$data['menu'] = 'd_master';
		$data['sub_menu'] = 'm_komoditas';	
		$data['skpd'] = $unit;
		$data['nav_admin'] = 'pertanian/nav_admin';	
		$data['skpd_nama'] = $this->db->query("select nama_unit from unit_profiles where unit_id = '".$unit."'")->row('nama_unit');
		$data['main_content'] = 'pertanian/master/v_komoditas';
		$this->load->view('theme/ekonomi', isset($data) ? $data : NULL);
	}
	
	function komoditas_list()
	{
			$unit = $this->session->userdata('unit');
			
			$this->limit = '10';
			$where = array();
			$like = array();
			$nama_komuditas = array();	
			$nama_skpd = array();	
			
			$offset = '0';
			$page = '1';		
			
			if (isset($_POST['limit']) && $_POST['limit'] != NULL)
			{
					$this->limit = $_POST['limit'];			
			}
			
			if (isset($_POST['ket_nama']) && $_POST['ket_nama'] != NULL)
			{
				$nama_komuditas = array('distan_komoditas.KET'=> $_POST['ket_nama']);	
			}
				
			if (isset($_POST['page']) && $_POST['page'] != NULL) {
					$page = $_POST['page'];
					$pageof = $_POST['page']-1;
					$offset = $pageof * $this->limit;
			}	
				$nama_skpd = array('distan_komoditas.SKPD_UNIT'=>$unit);	
				$where = array_merge($nama_skpd);
				$like = array_merge($nama_komuditas);
				$data['total'] =  $this->admin_model->ms_list('distan_komoditas',$where,$like,'distan_komoditas.KD_KOMD')->num_rows();
				$this->db->limit($this->limit, $offset);
				$data['list'] = $this->admin_model->ms_list('distan_komoditas',$where,$like,'distan_komoditas.KD_KOMD')->result();	
				//echo $this->db->last_query();		
				$data['page'] =  $page;
				$data['offset'] =  $offset;
				$data['limit'] =  $this->limit;
				$this->load->view('pertanian/master/v_komoditas_list',  $data);	
	}
	public function form_komoditas($id=false)
	{			
			$unit = $this->session->userdata('unit');			
			$this->form_validation->set_rules('KET', 'Keterangan', 'required');			
			
			if($id)
				{
					$data['komoditas_id'] = $this->admin_model->set_table_id('distan_komoditas','ID',array('ID'=>$id))->row();							
				}
				else
				{
					$data['komoditas_id'] = $this->admin_model->get_field('distan_komoditas');					
				}	
				
			$data['message'] = validation_errors();
			if ($this->form_validation->run() === FALSE)
			{									
				$data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');						
				
				$data['title'] = 'TPID : Tim Pengendali Inflasi Daerah Kabupaten Banyuwangi';	
				$data['menu'] = 'd_master';
				$data['sub_menu'] = 'm_komoditas';	
				$data['skpd'] = $unit;
				$data['nav_admin'] = 'pertanian/nav_admin';	
				$data['skpd_nama'] = $this->db->query("select nama_unit from unit_profiles where unit_id = '".$unit."'")->row('nama_unit');
				$data['main_content'] = 'pertanian/master/v_form_komoditas';
				$this->load->view('theme/ekonomi', isset($data) ? $data : NULL);		
			}
			else
			{		
					$kirim['KET'] = $this->input->post('KET');	
					
					if($id)
					{													
						$kirim['UPDATED'] = date('Y-m-d',strtotime('NOW'));	
						$kirim['SKPD_UNIT'] = $unit;						
						$this->db->where('ID',$id);
						$this->db->update('distan_komoditas', $kirim);
						$this->session->set_flashdata('message', 'Okey, Data Sudah Ter Update');
					}
					else
					{		
						$max_kode = $this->admin_model->max_kode_komuditas('distan_komoditas','distan_komoditas.KD_KOMD','distan_komoditas.SKPD_UNIT',$unit);					
						$kirim['KD_KOMD'] = $unit.''.$max_kode;						
						$kirim['SKPD_UNIT'] = $unit;
						$kirim['CREATED'] = date('Y-m-d',strtotime('NOW'));								
						$this->db->insert('distan_komoditas', $kirim);	
						$this->session->set_flashdata('message', 'Okey, Data Sudah Tersimpan');	
					}									
					redirect ('pertanian/admin/komoditas','refresh');						
			}		
		
	}
	public function del_komoditas($id=false)
	{					
			if($id)
			{			
				$this->db->delete('distan_komoditas',array('ID'=>$id));				
				$this->session->set_flashdata('message', 'Okey, Data Berhasil Dihapus.....');			
				redirect ('pertanian/admin/komoditas','refresh');
			}
			else
			{					
				echo "<script>
				alert('ALSERT');
				window.location.href='pertanian/admin/komoditas';
				</script>";
			}			
	}
	
	// INPUT DATA
	function input()
	{	
			$unit = $this->session->userdata('unit');				
			$data['title'] = 'TPID : Tim Pengendali Inflasi Daerah Kabupaten Banyuwangi';	
			$data['menu'] = 'd_input';
			$data['sub_menu'] = 'd_upload';	
			$data['skpd'] = $unit;
			$data['nav_admin'] = 'pertanian/nav_admin';	
			$data['skpd_nama'] = $this->db->query("select nama_unit from unit_profiles where unit_id = '".$unit."'")->row('nama_unit');
			$data['list_master'] = $this->admin_model->get_active_table_where('master_produksi','KODE_PROD','KET','master_produksi.skpd_unit',$unit);
			$data['list_wilayah'] = $this->admin_model->get_active_table('wilayah','kode','nama_wilayah');
			$data['main_content'] = 'pertanian/input/v_index';
			$this->load->view('theme/ekonomi', isset($data) ? $data : NULL);	
	}
	function ms_input_list()
	{
			$unit = $this->session->userdata('unit');				
			$this->limit = '10';
			$where = array();
			$where_skpd = array();
			$where_no = array();
			$like = array();		
			$offset = '0';
			$page = '1';	
			$kode_produksi = array();
			$no_kecamatan = array();
			$bulan_pil = array();
			$tahun_pil = array();	
			$komoditas = array();
			
			if (isset($_POST['limit']) && $_POST['limit'] != NULL)
			{
					$this->limit = $_POST['limit'];			
			}
			if (isset($_POST['kode_prod']) && $_POST['kode_prod'] != NULL) {
					$kode_prod = $_POST['kode_prod'];		
					$kode_produksi = array('distan_input_data.KODE_PROD'=>$kode_prod);
			}	
			if (isset($_POST['no_kec']) && $_POST['no_kec'] != NULL) {
					$no_kec = $_POST['no_kec'];		
					$no_kecamatan = array('distan_input_data.NO_KEC'=>$no_kec);
			}
			if (isset($_POST['bulan']) && $_POST['bulan'] != NULL) {
					$no_bulan = $_POST['bulan'];		
					$bulan_pil = array('distan_input_data.BULAN'=>$no_bulan);
			}
			if (isset($_POST['tahun']) && $_POST['tahun'] != NULL) {
					$no_tahun = $_POST['tahun'];		
					$tahun_pil = array('distan_input_data.TAHUN'=>$no_tahun);
			}	
			if (isset($_POST['nm_komod']) && $_POST['nm_komod'] != NULL) {
					$komod = $_POST['nm_komod'];		
					$komoditas = array('distan_input_data.NAMA_KOMODITAS'=>$komod);
			}	
			if (isset($_POST['page']) && $_POST['page'] != NULL) {
					$page = $_POST['page'];
					$pageof = $_POST['page']-1;
					$offset = $pageof * $this->limit;
			}
			
				$where = array_merge($kode_produksi,$no_kecamatan,$bulan_pil,$tahun_pil);
				$like = array_merge($komoditas);
				$data['total'] =  $this->admin_model->ms_list('distan_input_data',$where,$like,'distan_input_data.ID')->num_rows();
				$this->db->limit($this->limit, $offset);
				$data['list'] = $this->admin_model->ms_list('distan_input_data',$where,$like,'distan_input_data.ID')->result();
				$data['page'] =  $page;
				$data['offset'] =  $offset;
				$data['limit'] =  $this->limit;
				$this->load->view('pertanian/input/v_index_list',  $data);	
	}
	public function del_input_komoditas($id=false)
	{					
			if($id)
			{			
				$this->db->delete('distan_input_data',array('ID'=>$id));				
				$this->session->set_flashdata('message', 'Okey, Data Berhasil Dihapus.....');			
				redirect ('pertanian/admin/input','refresh');		
			}
			else
			{					
				echo "<script>
				alert('ALSERT');
				window.location.href='pertanian/admin/input';
				</script>";
			}			
	}
	
	function import()
	{				
			
			$unit = $this->session->userdata('unit');				
			$data['title'] = 'TPID : Tim Pengendali Inflasi Daerah Kabupaten Banyuwangi';	
			$data['menu'] = 'd_input';
			$data['sub_menu'] = 'd_upload';	
			$data['skpd'] = $unit;
			$data['nav_admin'] = 'pertanian/nav_admin';	
			$data['skpd_nama'] = $this->db->query("select nama_unit from unit_profiles where unit_id = '".$unit."'")->row('nama_unit');
			$data['list_produksi'] = $this->admin_model->get_active_table_where('master_produksi','KODE_PROD','KET','master_produksi.skpd_unit',$unit);
			$data['list_wilayah'] = $this->admin_model->get_active_table('wilayah','kode','nama_wilayah');
			$data['main_content'] = 'pertanian/input/v_import';
			$this->load->view('theme/ekonomi', isset($data) ? $data : NULL);
	}
	
	
	
	function do_upload()
	{	
		$unit = $this->session->userdata('unit');
		
		$config['upload_path'] = './assets/2016/dokumen/pertanian/';
		$config['allowed_types'] = 'xls';
		$this->load->library('upload', $config);
		if ( ! $this->upload->do_upload())
		{
			$data = array('error' => $this->upload->display_errors());
		}
		else
		{
            $data = array('error' => false);
			$upload_data = $this->upload->data();           
			$this->excel_reader->setOutputEncoding('CP1251');
			$file =  $upload_data['full_path'];
			$this->excel_reader->read($file);
			error_reporting(E_ALL ^ E_NOTICE);
			// Sheet 1 Or 2 etc
			$sheet_pilihan = $this->input->post('sheet_pil');
			$data = $this->excel_reader->sheets[$sheet_pilihan];           
			$dataexcel = Array();
			for ($i = 1; $i <= $data['numRows']; $i++) {
                            if($data['cells'][$i][1] == '') break;    
							$dataexcel[$i-1]['KODE_PROD'] = $this->input->post('kode_produksi');                       
                            $dataexcel[$i-1]['KODE_KMD'] = $data['cells'][$i][2];
							$dataexcel[$i-1]['NO_KEC'] = $this->input->post('kode_wil');								
							$dataexcel[$i-1]['BULAN'] = $this->input->post('bulan');
							$dataexcel[$i-1]['TAHUN'] = $this->input->post('tahun');
							$dataexcel[$i-1]['NAMA_KOMODITAS'] = $data['cells'][$i][3];
							$dataexcel[$i-1]['LUAS_PANEN'] =  $data['cells'][$i][4];
							$dataexcel[$i-1]['PROVITAS'] =  $data['cells'][$i][5];		
							$dataexcel[$i-1]['PRODUKSI'] = $data['cells'][$i][6];												
							$dataexcel[$i-1]['CREATED'] = date('Y-m-d H:i:s',strtotime('NOW'));							
							$dataexcel[$i-1]['SKPD_UNIT'] = $unit;							
			}          			
            $this->admin_model->tambah_input_pertanian($dataexcel);          
		}      
	    redirect('pertanian/admin/input');
	}
	
	public function form_input_komoditas($id=false)
	{			
			$unit = $this->session->userdata('unit');				
					
			$this->form_validation->set_rules('PRODUKSI', 'PRODUKSI', 'required');
			$this->form_validation->set_rules('LUAS_PANEN', 'LUAS_PANEN / (Ha)', 'required');
			$this->form_validation->set_rules('PROVITAS', 'PROVITAS / (Ku)', 'required');					
			if($id)
			{
				$data['input_id'] = $this->admin_model->set_table_id('distan_input_data','ID',array('ID'=>$id))->row();	
			}
			else
			{
				$data['input_id'] = $this->admin_model->get_field('distan_input_data');	
			}
			$data['message'] = validation_errors();
			if ($this->form_validation->run() === FALSE)
			{									
				$data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');				
				
				$data['title'] = 'TPID : Tim Pengendali Inflasi Daerah Kabupaten Banyuwangi';	
				$data['menu'] = 'd_input';
				$data['sub_menu'] = 'd_upload';					
				$data['nav_admin'] = 'pertanian/nav_admin';					
				$data['main_content'] = 'pertanian/input/v_form_input';
				$this->load->view('theme/ekonomi', isset($data) ? $data : NULL);		
			}
			else
			{							
					$luas_kode = $this->input->post('LUAS_PANEN');	
					$kirim['LUAS_PANEN'] = str_replace(',','',$luas_kode);
					$kirim['PROVITAS'] = $this->input->post('PROVITAS');	
					$produksi_kode = $this->input->post('PRODUKSI');	
					$kirim['PRODUKSI'] = str_replace(',','',$produksi_kode);	
					
					if($id)
					{													
						$kirim['UPDATED'] = date('Y-m-d',strtotime('NOW'));											
						$this->db->where('ID',$id);
						$this->db->update('distan_input_data', $kirim);
						$this->session->set_flashdata('message', 'Okey, Data Sudah Ter Update');
					}
					else
					{		
						$kirim['CREATED'] = date('Y-m-d',strtotime('NOW'));								
						$this->db->insert('distan_input_data', $kirim);	
						$this->session->set_flashdata('message', 'Okey, Data Sudah Tersimpan');	
					}			
					redirect ('pertanian/admin/input','refresh');					
									
			}		
		
	}	
	
	
	function laporan()
	{		
		$unit = $this->session->userdata('unit');	
		$data['title'] = 'TPID : Tim Pengendali Inflasi Daerah Kabupaten Banyuwangi';	
			$data['list_produksi'] = $this->admin_model->get_active_table_where('master_produksi','KODE_PROD','KET','skpd_unit',$unit);
			$data['list_wilayah'] = $this->admin_model->get_active_table('wilayah','kode','nama_wilayah');
		$data['menu'] = 'd_laporan';
		$data['sub_menu'] = 'd_pdf';					
		$data['nav_admin'] = 'pertanian/nav_admin';					
		$data['main_content'] = 'pertanian/laporan/v_index';
		$this->load->view('theme/ekonomi', isset($data) ? $data : NULL);		
	}
	public function laporan_pdf()
	{
		$unit = $this->session->userdata('unit');	
			$like = array();
			$jns_produksi = array();
			$no_kec = array();
			$bulan_pil = array();
			$tahun_pil = array();			
			$jns_produksi = array('distan_input_data.KODE_PROD'=> $_POST['kode_produksi']);
			$no_kec = array('distan_input_data.NO_KEC'=> $_POST['kode_kec']);
			$bulan_isi = array('distan_input_data.BULAN'=> $_POST['bulan']);
			$tahun_isi = array('distan_input_data.TAHUN'=> $_POST['tahun']);
			$jns_produksi_pil = $this->input->post('kode_produksi');
			$no_kec_pil = $this->input->post('kode_kec');		
			$bulan_pil = $this->input->post('bulan');
			$tahun_pil = $this->input->post('tahun');
		$data['kecamatan'] = $this->db->query("SELECT * FROM wilayah WHERE kode = '".$no_kec_pil."'")->row('nama_wilayah');
		$data['produksi'] = $this->db->query("SELECT * FROM master_produksi WHERE KODE_PROD = '".$jns_produksi_pil."'")->row('KET');		
		$data['bulan_pil'] = $this->input->post('bulan');
		$data['tahun_pil'] = $this->input->post('tahun');	
		$where = array_merge($jns_produksi,$no_kec,$bulan_isi,$tahun_isi);
		$data['list'] = $this->admin_model->ms_list('distan_input_data',$where,$like,'distan_input_data.ID')->result();		
		if($jns_produksi_pil != '' && $no_kec_pil != '')
		{
			$this->load->view('pertanian/laporan/pdf_produksi',$data);
		}
		else
		{
			echo 'Not Results';
		}
		
	}
	
	function grafik()
	{				
			$unit = $this->session->userdata('unit');	
			$data['title'] = 'TPID : Tim Pengendali Inflasi Daerah Kabupaten Banyuwangi';	
			$data['list_produksi'] = $this->admin_model->get_active_table_where('master_produksi','KODE_PROD','KET','skpd_unit',$unit);
			$data['list_wilayah'] = $this->admin_model->get_active_table('wilayah','kode','nama_wilayah');
			$data['menu'] = 'd_laporan';
			$data['sub_menu'] = 'd_grafik';					
			$data['nav_admin'] = 'pertanian/nav_admin';					
			$data['main_content'] = 'pertanian/laporan/v_grafik';
			$this->load->view('theme/ekonomi', isset($data) ? $data : NULL);	
	}
	function grafik_list()
	{
			$unit = $this->session->userdata('unit');	
			$this->limit = '12';
			$where = array();
			$where_skpd = array();
			$where_no = array();
			$like = array();		
			$offset = '0';
			$page = '1';	
			$kode_produksi = array();
			$no_kecamatan = array();
			$bulan_pil = array();
			$tahun_pil = array();	
			$komoditas = array();
			
			$kode_produksi_beras = array();
			$kode_produksi_jagung = array();
			$kode_produksi_kedelai = array();
			$kode_produksi_ubi = array();
			$kode_produksi_kacang = array();
			
			if (isset($_POST['limit']) && $_POST['limit'] != NULL)
			{
					$this->limit = $_POST['limit'];			
			}
			if (isset($_POST['kode_prod']) && $_POST['kode_prod'] != NULL) {
					$kode_prod = $_POST['kode_prod'];		
					$kode_produksi = array('KODE_PROD'=>$kode_prod);
					
			}	
			if (isset($_POST['no_kec']) && $_POST['no_kec'] != NULL) {
					$no_kec = $_POST['no_kec'];		
					$no_kecamatan = array('NO_KEC'=>$no_kec);
			}
			if (isset($_POST['bulan']) && $_POST['bulan'] != NULL) {
					$no_bulan = $_POST['bulan'];		
					$bulan_pil = array('BULAN'=>$no_bulan);
			}
			if (isset($_POST['tahun']) && $_POST['tahun'] != NULL) {
					$no_tahun = $_POST['tahun'];		
					$tahun_pil = array('TAHUN'=>$no_tahun);
			}	
			if (isset($_POST['nm_komod']) && $_POST['nm_komod'] != NULL) {
					$komod = $_POST['nm_komod'];		
					$komoditas = array('NAMA_KOMODITAS'=>$komod);
			}	
			if (isset($_POST['page']) && $_POST['page'] != NULL) {
					$page = $_POST['page'];
					$pageof = $_POST['page']-1;
					$offset = $pageof * $this->limit;
			}
				$kode_produksi_beras = array('KODE_PROD' => '201020001');
				$kode_produksi_jagung =  array('KODE_PROD' => '201020002');
				$kode_produksi_kedelai =  array('KODE_PROD' => '201020003');
				$kode_produksi_ubi = array('KODE_PROD' => '201020004');
				$kode_produksi_kacang =  array('KODE_PROD' => '201020006');
				
				$where = array_merge($kode_produksi,$no_kecamatan,$bulan_pil,$tahun_pil);
				
				$where_beras = array_merge($kode_produksi_beras,$no_kecamatan);
				$where_jagung = array_merge($kode_produksi_jagung,$no_kecamatan);
				$where_kedelai = array_merge($kode_produksi_kedelai,$no_kecamatan);
				$where_ubi = array_merge($kode_produksi_ubi,$no_kecamatan);
				$where_kacang = array_merge($kode_produksi_kacang,$no_kecamatan);
				
				$like = array_merge($komoditas);
				$data['total'] =  $this->admin_model->ms_list('distan_input_data',$no_kecamatan,$like,'ID')->num_rows();
				$this->db->limit($this->limit, $offset);
				$data['list_beras'] = $this->admin_model->ms_list('distan_input_data',$where_beras,$like,'BULAN')->result();				
				$data['list_jagung'] = $this->admin_model->ms_list('distan_input_data',$where_jagung,$like,'BULAN')->result();
				$data['list_kedelai'] = $this->admin_model->ms_list('distan_input_data',$where_kedelai,$like,'BULAN')->result();
				$data['list_ubi'] = $this->admin_model->ms_list('distan_input_data',$where_ubi,$like,'BULAN')->result();
				$data['list_kacang'] = $this->admin_model->ms_list('distan_input_data',$where_kacang,$like,'BULAN')->result();
				//echo $this->db->last_query();
				$data['pertanian'] = $this->db->query("SELECT * FROM (`distan_input_data`) WHERE `KODE_KMD` = '201020001' ORDER BY `ID` ASC")->result();
				
				$data['page'] =  $page;
				$data['offset'] =  $offset;
				$data['limit'] =  $this->limit;
				$this->load->view('pertanian/laporan/v_grafik_list',  $data);	
	}
	
	}?>