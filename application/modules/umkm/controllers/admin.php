<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Admin extends CI_Controller {

	private $error = array();
    function __construct()
    {
        parent::__construct();
		$this->load->library('form_validation');
		$this->load->model(array('umkm/admin_model'));
		
		$this->load->library('pdf');
		$this->load->library(array('PHPExcel','PHPExcel/IOFactory','excel_reader'));
		$this->load->helper(array('url','language'));
		$this->load->library('googlemaps');
		
		if (!$this->ion_auth->logged_in())
        {
            $this->session->set_flashdata('message', 'Anda Harus login');        		
			echo "<script> window.location='".base_url()."'</script> ";			
        }	
	}	

public function dashboard()
{
    $data['total'] = $this->admin_model->count_all();
    $data['by_province'] = $this->admin_model->count_group('provinsi', 10);
    $data['by_kabupaten'] = $this->admin_model->count_group('kabupaten', 10);
    $data['recent'] = $this->admin_model->get_recent(10);

    $data['province_labels'] = array_column($data['by_province'], 'group_name');
    $data['province_values'] = array_column($data['by_province'], 'count');

    $data['kabupaten_labels'] = array_column($data['by_kabupaten'], 'group_name');
    $data['kabupaten_values'] = array_column($data['by_kabupaten'], 'count');

    $this->load->view('umkm/v_dashboard', $data);
}



	
public function ajax_list()
{
    $post = $this->input->post();

    // Pastikan nilai default aman
    $draw   = isset($post['draw']) ? intval($post['draw']) : 1;
    $start  = isset($post['start']) ? intval($post['start']) : 0;
    $length = isset($post['length']) ? intval($post['length']) : 10;

    // Ambil data
    $list = $this->admin_model->get_datatables();
    if (!is_array($list)) {
        $list = [];
    }

    $data = [];
    $no = $start;

    foreach ($list as $row) {
        $no++;

        $id = isset($row->id_data_badan_usaha) ? (int)$row->id_data_badan_usaha : 0;

        $data[] = [
            $no,
            htmlspecialchars($row->nama_lengkap_perusahaan ?? '-', ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($row->nama_komersil ?? '-', ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($row->provinsi ?? '-', ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($row->kabupaten ?? '-', ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($row->kecamatan ?? '-', ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($row->ponsel ?? '-', ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($row->email ?? '-', ENT_QUOTES, 'UTF-8'),
            '<button class="btn btn-sm btn-primary" onclick="viewDetail('.$id.')">View</button>'
        ];
    }

    // Output JSON
    echo json_encode([
        "draw" => $draw,
        "recordsTotal" => $this->admin_model->count_all(),
        "recordsFiltered" => $this->admin_model->count_filtered(),
        "data" => $data
    ]);
    exit;
}




	public function chart_by_province()
{
    $rows = $this->admin_model->count_group('provinsi', 20) ?? [];

    $labels = array_map(function($item) {
        return $item['group'] ?: 'Tidak diketahui';
    }, $rows);

    $data = array_map(fn($item) => (int)$item['total'], $rows);

    return $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode(compact('labels','data')));
}

	
	function umkm_kelembagaan()
	{			
		$unit = $this->session->userdata('unit');
		$data['title'] = 'UMKM : Usaha Mikro Kecil dan Menengah';	
		$data['menu'] = 'd_master';
		$data['sub_menu'] = 'umkm_lembaga';	
		$data['skpd'] = $unit;
		$data['nav_admin'] = 'theme/2016/nav_admin';	
		$data['nav_admin_content'] = 'umkm/nav_admin';	
		$data['skpd_nama'] = $this->db->query("select nama_unit from unit_profiles where unit_id = '".$unit."'")->row('nama_unit');
		$data['list_kec'] = $this->admin_model->get_active_table('v_kecamatan','NO_KEC','NAMA_KEC');
		$data['content'] = 'umkm/master/v_umkm_kelembagaan';
		$this->load->view('theme/umkm', isset($data) ? $data : NULL);
	}
	
	function umkm_kelembagaan_list()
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
			if (isset($_POST['nokec']) && $_POST['nokec'] != NULL)
			{
				$where = array('umkm_kelembagaan.NO_KEC'=> $_POST['nokec']);	
			}
			if (isset($_POST['nm_usaha']) && $_POST['nm_usaha'] != NULL)
			{
				$like = array('umkm_kelembagaan.NAMA_USAHA'=> $_POST['nm_usaha']);	
			}
			if (isset($_POST['page']) && $_POST['page'] != NULL) {
					$page = $_POST['page'];
					$pageof = $_POST['page']-1;
					$offset = $pageof * $this->limit;
			}			
				$data['total'] =  $this->admin_model->ms_list('umkm_kelembagaan',$where,$like,'ID')->num_rows();
				$this->db->limit($this->limit, $offset);
				$data['list'] = $this->admin_model->ms_list('umkm_kelembagaan',$where,$like,'ID')->result();
				//echo $this->db->last_query();			
				$data['page'] =  $page;
				$data['offset'] =  $offset;
				$data['limit'] =  $this->limit;
				$this->load->view('umkm/master/v_umkm_kelembagaan_list',  $data);	
	}
	function get_deskel($id)
	{
		
		$tmp 	= '';
		$data 	= $this->admin_model->get_kel($id);
		if(!empty($data)) 
		{			
			$tmp .=	"<option value=''>Pilih Desa/Kelurahan</option>";
			foreach($data as $row)
			{					
			     $tmp .= "<option value='".$row->NO_KEL."'>".$row->NAMA_KEL."</option>";				
			}
			
		} 
		else
		{
			$tmp .=	"<option value=''>Pilih Desa/Kelurahan</option>";	
		}
		die($tmp);		
	}
	function get_kbli($id)
	{
		
		$tmp 	= '';
		$data 	= $this->admin_model->get_kbli($id);
		if(!empty($data)) 
		{			
			$tmp .=	"<option value=''>Pilih KBLI</option>";
			foreach($data as $row)
			{					
			     $tmp .= "<option value='".$row->KODE_DETAIL."'>".$row->KET."</option>";				
			}
			
		} 
		else
		{
			$tmp .=	"<option value=''>Pilih KBLI/option>";	
		}
		die($tmp);		
	}
	public function form_umkm($id=false)
	{			
			$unit = $this->session->userdata('unit');
				
			$this->form_validation->set_rules('NAMA_USAHA', 'NAMA_USAHA', 'required');
			$this->form_validation->set_rules('NAMA_PEMILIK', 'NAMA_PEMILIK', 'required');
			$this->form_validation->set_rules('NO_KEC', 'NO_KEC', 'required');
			$this->form_validation->set_rules('NO_KEL', 'NO_KEL', 'required');
			$this->form_validation->set_rules('ALAMAT', 'ALAMAT', 'required');
			$this->form_validation->set_rules('NO_TELP', 'NO_TELP', 'required');
			$this->form_validation->set_rules('EMAIL', 'EMAIL', 'required');
			$this->form_validation->set_rules('CP_NAMA', 'CP_NAMA', 'required');
			$this->form_validation->set_rules('CP_TELP', 'CP_TELP', 'required');
			$this->form_validation->set_rules('THN_BERDIRI', 'THN_BERDIRI', 'required');
			
			
				if($id)
				{
					$data['umkm'] = $this->admin_model->set_table_id($id)->row();												
				}
				else
				{
					$data['umkm'] = $this->admin_model->get_field('umkm_kelembagaan');					
				}		
			$data['message'] = validation_errors();
			if ($this->form_validation->run() === FALSE)
			{					
				$data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');		
				
				$data['list_kec'] = $this->admin_model->get_active_table('v_kecamatan','NO_KEC','NAMA_KEC');
				$data['list_kel'] = $this->admin_model->get_active_table('v_unor_smart','NO_KEL','NAMA_KEL');
				$data['list_kbli'] = $this->admin_model->get_active_table_dua('umkm_kbli_2015','ID','KATEGORI','JUDUL');
				$data['list_kbli_sub'] = $this->admin_model->get_active_table('umkm_kbli_2015_detail','KODE_DETAIL','KET');
				$data['title'] = 'UMKM : Usaha Mikro Kecil dan Menengah';	
				$data['menu'] = 'd_master';
				$data['sub_menu'] = 'umkm_lembaga';	
				$data['skpd'] = $unit;
				$data['nav_admin'] = 'theme/2016/nav_admin';	
				$data['nav_admin_content'] = 'umkm/nav_admin';				
				$data['skpd_nama'] = $this->db->query("select nama_unit from unit_profiles where unit_id = '".$unit."'")->row('nama_unit');
				$data['content'] = 'umkm/master/v_form_umkm';				
				$this->load->view('theme/umkm', isset($data) ? $data : NULL);		
			}
			else
			{
				
				$kirim['NAMA_USAHA'] = $this->input->post('NAMA_USAHA');
				$kirim['NAMA_PEMILIK'] = $this->input->post('NAMA_PEMILIK');
				$kirim['NO_KEC'] = $this->input->post('NO_KEC');
				$kirim['NO_KEL'] = $this->input->post('NO_KEL');
				$kirim['ALAMAT'] = $this->input->post('ALAMAT');				
				$kirim['NO_TELP'] = $this->input->post('NO_TELP');
				$kirim['EMAIL'] = $this->input->post('EMAIL');
				$kirim['CP_NAMA'] = $this->input->post('CP_NAMA');
				$kirim['CP_TELP'] = $this->input->post('CP_TELP');
				$kirim['THN_BERDIRI'] = $this->input->post('THN_BERDIRI');	
				$kirim['KODE_KBLI'] = $this->input->post('KODE_KBLI');
				$kirim['KODE_KBLI_SUB'] = $this->input->post('KODE_KBLI_SUB');					
				$kirim['DESC_USAHA'] = $this->input->post('DESC_USAHA');	
				$kirim['IZIN_JNS'] = $this->input->post('IZIN_JNS');
				$kirim['STATUS_USAHA'] = $this->input->post('STATUS_USAHA');
				$kirim['IZIN_JNS'] = $this->input->post('IZIN_JNS');
				
				if ($id)
				{										
					$this->db->where('ID',$id);
					$this->db->update('umkm_kelembagaan', $kirim);
					$this->session->set_flashdata('message', 'Okey, Data Sudah Ter Update');	
				}
				else
				{														
					$this->db->insert('umkm_kelembagaan', $kirim);	
					$this->session->set_flashdata('message', 'Okey, Data Sudah Tersimpan');		
					
				}					
				redirect ('umkm/admin/umkm_kelembagaan/','refresh');						
			}		
		
	}
	public function del_umkm($id=false)
	{					
			if($id)
			{			
				$this->db->delete('umkm_kelembagaan',array('ID'=>$id));
				$this->session->set_flashdata('message', 'Okey, Data Berhasil Dihapus.....');			
				redirect ('umkm/admin/umkm_kelembagaan/','refresh');					
			}
			else
			{					
				echo "<script>
				alert('ALSERT');
				window.location.href='umkm/admin/umkm_kelembagaan';
				</script>";
			}			
	}	
	public function detail_kelembagaan($id=false)
	{	
		$unit = $this->session->userdata('unit');
		$data['username'] = $unit;
		$data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');
		$this->load->library('googlemaps');
		
		$detail_data = $this->db->query('select * from umkm_kelembagaan where ID = "'.$id.'"');
		$data['detail_umkm'] = $detail_data->row();	
		$detail_umkm = $detail_data->row();	
			
		$map = $this->db->query('select * from umkm_kelembagaan_detail_map where KD_LEMBAGA = "'.$id.'"');		
		$kode_map = $map->row();	
		
		$data['foto'] = $this->db->query('select * from umkm_kelembagaan_detail where KD_LEMBAGA = "'.$id.'" AND ACTIVE = 1')->result();
		
				if(!$map->num_rows() > 0){
				$config['onrightclick'] = "insertDatabase(event.latLng.lat(),event.latLng.lng());";
				$config['center'] = '-8.263136993960465, 114.3402099609375'; 
				$config['zoom'] = '9';
				}else{				
				$config['center'] = $kode_map->LAT.', '.$kode_map->LNG;	
				$config['zoom'] = '15';			
				}
				
		$this->googlemaps->initialize($config);
				if($map->num_rows() > 0)
				{				
					$lt = $kode_map->LAT;
					$ln = $kode_map->LNG;				
					$idmap = $kode_map->ID;				
					$marker['title'] = $id;				
					
					$marker['draggable'] = true;
					$marker['position'] = $lt.','. $ln;
					$marker['onrightclick'] = 'deleteDatabase('.$idmap.');';
					$marker['ondragend'] = 'updateDatabase(event.latLng.lat(), event.latLng.lng(),'.$idmap.');';						
					$marker['onclick'] = 'detailmap("'.$detail_umkm->ID.'");';
					$this->googlemaps->add_marker($marker);					
				}
		$data['map'] = $this->googlemaps->create_map();
		
		
		
				$data['title'] = 'UMKM : Usaha Mikro Kecil dan Menengah';	
				$data['menu'] = 'd_master';
				$data['sub_menu'] = 'umkm_lembaga';	
				$data['skpd'] = $unit;
				$data['nav_admin'] = 'theme/2016/nav_admin';	
				$data['nav_admin_content'] = 'umkm/nav_admin';				
				$data['skpd_nama'] = $this->db->query("select nama_unit from unit_profiles where unit_id = '".$unit."'")->row('nama_unit');
				$data['content'] = 'umkm/master/v_umkm_detail_kelembagaan';				
				$this->load->view('theme/umkm', isset($data) ? $data : NULL);	
    }	
	
	function record_insert_map($lat,$lng,$id)
	
	{
			$unit = $this->session->userdata('unit');
			$data = array(
			'LAT' =>$lat,
			'LNG' => $lng,
			'CREATED' => date('Y-m-d',strtotime('NOW')),
			'CREATED_BY' => $unit,
			'KD_LEMBAGA' => $id

		);
		
		$this->db->insert('umkm_kelembagaan_detail_map', $data);
	
	}


	function record_update_map($lat,$lng,$idmap)
	
	{
			$data = array(
			'LAT' =>$lat,
			'LNG' => $lng
		

		);
		$this->db->where('ID',$idmap);
		$this->db->update('umkm_kelembagaan_detail_map', $data);
	
	}


	function record_delete_map($idmap)
	
	{
	
		$this->db->where('ID',$idmap);
		return $this->db->delete('umkm_kelembagaan_detail_map');
	
	}
function form_foto($id=false)
	{

			$this->load->library('form_validation');		
			$this->form_validation->set_rules('file','Image','callback__file_upload');	
			if($this->form_validation->run() === FALSE)
			{

				$data['error'] ='';			
				$data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');	
			
				redirect('umkm/admin/detail_kelembagaan/'.$id);	
			}else{
				$data=$this->upload->data();	   
				$image_data = $this->upload->data();


				
				 $config['image_library'] = 'gd2';
				 $config['source_image'] =  $image_data['full_path'];
				 $config['new_image'] = FCPATH . 'assets/2016/gallery/thumb';
				 $config['maintain_ratio'] = FALSE;
				 $config['width'] = 314;
				 $config['height'] = 235;				
				
				

				$this->load->library('image_lib', $config);
				$this->image_lib->resize();
				$this->image_lib->clear();
		

				 $configa['image_library'] = 'gd2';
				 $configa['source_image'] =  $image_data['full_path'];
				 $configa['new_image'] = FCPATH . 'assets/2016/gallery/resize';
				 $configa['maintain_ratio'] = TRUE;
				 $configa['width'] = 1024;
				 $configa['height'] = 768;			
				

				$this->load->library('image_lib', $configa);
				$this->image_lib->initialize($configa);
				$this->image_lib->resize();
				$this->image_lib->clear();			

				$insert['foto'] = $data['file_name']; 
				$insert['KD_LEMBAGA'] =  $id;				
				$insert['active'] = '1';
				$insert['CREATED'] = date('Y-m-d H:i:s', strtotime('now'));
				$insert['CREATED_BY'] = $unit = $this->session->userdata('unit');
	
				$this->db->insert('umkm_kelembagaan_detail',$insert);

				redirect('umkm/admin/detail_kelembagaan/'.$id);			
			}		
		
		
	}
	
	function form_foto_produksi($id=false)
	{

			$this->load->library('form_validation');		
			$this->form_validation->set_rules('file','Image','callback__file_upload');	
			if($this->form_validation->run() === FALSE)
			{

				$data['error'] ='';			
				$data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');	
			
				redirect('umkm/admin/detail_produksi/'.$id);	
			}else{
				$data=$this->upload->data();	   
				$image_data = $this->upload->data();


				
				 $config['image_library'] = 'gd2';
				 $config['source_image'] =  $image_data['full_path'];
				 $config['new_image'] = FCPATH . 'assets/2016/gallery/thumb';
				 $config['maintain_ratio'] = FALSE;
				 $config['width'] = 314;
				 $config['height'] = 235;				
				
				

				$this->load->library('image_lib', $config);
				$this->image_lib->resize();
				$this->image_lib->clear();
		

				 $configa['image_library'] = 'gd2';
				 $configa['source_image'] =  $image_data['full_path'];
				 $configa['new_image'] = FCPATH . 'assets/2016/gallery/resize';
				 $configa['maintain_ratio'] = TRUE;
				 $configa['width'] = 1024;
				 $configa['height'] = 768;			
				

				$this->load->library('image_lib', $configa);
				$this->image_lib->initialize($configa);
				$this->image_lib->resize();
				$this->image_lib->clear();			

				$insert['foto'] = $data['file_name']; 
				$insert['KD_LEMBAGA'] =  $id;				
				$insert['active'] = '1';
				$insert['CREATED'] = date('Y-m-d', strtotime('NOW'));				
	
				$this->db->insert('umkm_produksi_detail',$insert);

				redirect('umkm/admin/detail_produksi/'.$id);			
			}		
		
		
	}
	
	function delfoto($kode,$id)
	{
	   	$this->db->update('umkm_kelembagaan_detail',array('active'=>'0'),array('KD_LEMBAGA'=>$kode,'ID'=>$id));
		redirect('umkm/admin/detail_kelembagaan/'.$kode);	
	}	
	public function _file_upload(){	
			   //Create location if it does not exist
				$upload_path = FCPATH . 'assets/2016/gallery';	
				$config['allowed_types'] = 'jpg|png|jpeg|JPG';
				$config['upload_path'] = $upload_path;
				$config['encrypt_name'] = true;
				$config['remove_spaces'] = true;
				$config['create_thumb'] = true; 
				$config['max_size'] = '800000';
				//Should be defined in Kilobytes
						
				$this->load->library('upload', $config);
					if (!$this->upload->do_upload('file')){
					$errors=$this->upload->display_errors();
					$this->form_validation->set_message(__FUNCTION__, $this->upload->display_errors());
					return false;
				}else{
					return true;
				}
		}	

	function umkm_detail_pop($id)
	{
		$master_umkm = $this->db->query('SELECT * FROM umkm_kelembagaan where ID = "'.$id.'"');	
		$this->data['detail_umkm'] = $master_umkm->row();	
		$this->data['foto'] = $this->db->query('select * from umkm_kelembagaan_detail where KD_LEMBAGA = "'.$id.'" AND active = 1')->result();		
		$this->load->view('umkm/master/v_popup_umkm',$this->data);
	}
	public function detail_klasifikasi($id=false)
	{	
		$unit = $this->session->userdata('unit');
		$data['username'] = $unit;
		$data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');
		
		$detail_data = $this->db->query('select * from umkm_kelembagaan where ID = "'.$id.'"');
		$data['detail_umkm'] = $detail_data->row();	
		$detail_umkm = $detail_data->row();	
		
				$data['title'] = 'UMKM : Usaha Mikro Kecil dan Menengah';	
				$data['menu'] = 'd_master';
				$data['sub_menu'] = 'umkm_lembaga';	
				$data['skpd'] = $unit;
				$data['nav_admin'] = 'theme/2016/nav_admin';	
				$data['nav_admin_content'] = 'umkm/nav_admin';				
				$data['skpd_nama'] = $this->db->query("select nama_unit from unit_profiles where unit_id = '".$unit."'")->row('nama_unit');
				$data['content'] = 'umkm/master/v_umkm_detail_klasifikasi';				
				$this->load->view('theme/umkm', isset($data) ? $data : NULL);	
    }	
	
	function detail_klasifikasi_list($id=false)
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
				$where = array('KD_LEMBAGA' => $id);	
				$data['total'] =  $this->admin_model->ms_list('umkm_klasifikasi',$where,$like,'ID')->num_rows();
				$this->db->limit($this->limit, $offset);
				$data['list'] = $this->admin_model->ms_list('umkm_klasifikasi',$where,$like,'ID')->result();	
				
				$data['page'] =  $page;
				$data['offset'] =  $offset;
				$data['limit'] =  $this->limit;
				$this->load->view('umkm/master/v_umkm_detail_klasifikasi_list',  $data);	
	}
	public function form_umkm_klasifikasi($kode=false,$id=false)
	{			
			$unit = $this->session->userdata('unit');
				
			$master_umkm = $this->db->query('SELECT * FROM umkm_kelembagaan where ID = "'.$kode.'"');	
			$data['detail_umkm'] = $master_umkm->row();	
			$this->form_validation->set_rules('TAHUN', 'TAHUN', 'required');
			$this->form_validation->set_rules('ASSET', 'ASSET', 'required');
			$this->form_validation->set_rules('NILAI_JUAL', 'NILAI_JUAL', 'required');
			$this->form_validation->set_rules('KLASIFIKASI', 'KLASIFIKASI', 'required');
			
			
			
				if($id)
				{
					$data['umkm'] = $this->db->query("SELECT * FROM umkm_klasifikasi WHERE ID = '".$id."'")->row();												
				}
				else
				{
					$data['umkm'] = $this->admin_model->get_field('umkm_klasifikasi');					
				}		
			$data['message'] = validation_errors();
			if ($this->form_validation->run() === FALSE)
			{					
				$data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');					
				
				$data['title'] = 'UMKM : Usaha Mikro Kecil dan Menengah';	
				$data['menu'] = 'd_master';
				$data['sub_menu'] = 'umkm_lembaga';	
				$data['skpd'] = $unit;
				$data['nav_admin'] = 'theme/2016/nav_admin';	
				$data['nav_admin_content'] = 'umkm/nav_admin';				
				$data['skpd_nama'] = $this->db->query("select nama_unit from unit_profiles where unit_id = '".$unit."'")->row('nama_unit');
				$data['content'] = 'umkm/master/v_form_umkm_klasifikasi';				
				$this->load->view('theme/umkm', isset($data) ? $data : NULL);		
			}
			else
			{
				
				
				
				$kirim['KD_LEMBAGA'] = $kode;
				$kirim['TAHUN'] = $this->input->post('TAHUN');
				$kirim['ASSET'] = $this->input->post('ASSET');
				$kirim['NILAI_JUAL'] = $this->input->post('NILAI_JUAL');
				$kirim['KLASIFIKASI'] = $this->input->post('KLASIFIKASI');
				
				if ($id)
				{				
					$kirim['UPDATED'] = date('Y-m-d',strtotime('NOW'));						
					$this->db->where('ID',$id);
					$this->db->update('umkm_klasifikasi', $kirim);
					$this->session->set_flashdata('message', 'Okey, Data Sudah Ter Update');	
				}
				else
				{					
					$kirim['CREATED'] = date('Y-m-d',strtotime('NOW'));											
					$this->db->insert('umkm_klasifikasi', $kirim);	
					$this->session->set_flashdata('message', 'Okey, Data Sudah Tersimpan');		
					
				}					
				redirect ('umkm/admin/detail_klasifikasi/'.$kode,'refresh');						
			}		
		
	}
	
	
	function delete_umkm_klasifikasi($kode=false,$id=false)
	{					
			if($id)
			{			
				$this->db->delete('umkm_klasifikasi',array('ID'=>$id));
				$this->session->set_flashdata('message', 'Okey, Data Berhasil Dihapus.....');			
				redirect('umkm/admin/detail_klasifikasi/'.$kode);				
			}
			else
			{					
				echo "<script>
				alert('ALSERT');
				window.location.href='umkm/admin/detail_klasifikasi/".$kode."';
				</script>";
			}			
	}	
	
	public function detail_produksi($id=false)
	{	
		$unit = $this->session->userdata('unit');
		$data['username'] = $unit;
		$data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');
		
		$detail_data = $this->db->query('select * from umkm_kelembagaan where ID = "'.$id.'"');
		$data['detail_umkm'] = $detail_data->row();	
		$detail_umkm = $detail_data->row();	
		$data['foto'] = $this->db->query("SELECT * FROM umkm_produksi_detail WHERE KD_LEMBAGA = '".$id."' AND active = '1'")->result();	
				$data['title'] = 'UMKM : Usaha Mikro Kecil dan Menengah';	
				$data['menu'] = 'd_master';
				$data['sub_menu'] = 'umkm_lembaga';	
				$data['skpd'] = $unit;
				$data['nav_admin'] = 'theme/2016/nav_admin';	
				$data['nav_admin_content'] = 'umkm/nav_admin';				
				$data['skpd_nama'] = $this->db->query("select nama_unit from unit_profiles where unit_id = '".$unit."'")->row('nama_unit');
				$data['content'] = 'umkm/master/produksi_umkm';				
				$this->load->view('theme/umkm', isset($data) ? $data : NULL);	
    }	
	
	function detail_produksi_list($id=false)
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
						
				
				$data['total'] =  $this->admin_model->ms_produksi_list($id)->num_rows();
				$this->db->limit($this->limit, $offset);
				$data['list'] = $this->admin_model->ms_produksi_list($id)->result();					
				$data['page'] =  $page;
				$data['offset'] =  $offset;
				$data['limit'] =  $this->limit;
				$this->load->view('umkm/master/produksi_umkm_list',  $data);	
	}
	function delfoto_produksi($kode,$id)
	{
	   	$this->db->update('umkm_produksi_detail',array('active'=>'0'),array('KD_LEMBAGA'=>$kode,'ID'=>$id));
		redirect('umkm/admin/detail_produksi/'.$kode);	
	}	
	public function form_umkm_produksi($kode=false,$id=false)
	{			
			$unit = $this->session->userdata('unit');
				
			$master_umkm = $this->db->query('SELECT * FROM umkm_kelembagaan where ID = "'.$kode.'"');	
			$data['detail_umkm'] = $master_umkm->row();	
			$this->form_validation->set_rules('TAHUN', 'TAHUN', 'required');
			$this->form_validation->set_rules('KODE_KBLI', 'KODE_KBLI', 'required');
			$this->form_validation->set_rules('KODE_KBLI_SUB', 'KODE_KBLI_SUB', 'required');
			
			
			
			
				if($id)
				{
					$data['umkm'] = $this->db->query("SELECT umkm_produksi.*,umkm_kbli_2015_detail.KET AS KAT_KBLI FROM umkm_produksi left join umkm_kbli_2015_detail ON umkm_kbli_2015_detail.KODE_DETAIL = umkm_produksi.KODE_KBLI_SUB WHERE umkm_produksi.ID = '".$id."'")->row();												
				}
				else
				{
					$data['umkm'] = $this->admin_model->get_field('umkm_produksi');					
				}		
				$data['list_kbli'] = $this->admin_model->get_active_table_dua('umkm_kbli_2015','ID','KATEGORI','JUDUL');
				$data['list_kbli_sub'] = $this->admin_model->get_active_table('umkm_kbli_2015_detail','KODE_DETAIL','KET');
				
			$data['message'] = validation_errors();
			if ($this->form_validation->run() === FALSE)
			{					
				$data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');					
				
				$data['title'] = 'UMKM : Usaha Mikro Kecil dan Menengah';	
				$data['menu'] = 'd_master';
				$data['sub_menu'] = 'umkm_lembaga';	
				$data['skpd'] = $unit;
				$data['nav_admin'] = 'theme/2016/nav_admin';	
				$data['nav_admin_content'] = 'umkm/nav_admin';				
				$data['skpd_nama'] = $this->db->query("select nama_unit from unit_profiles where unit_id = '".$unit."'")->row('nama_unit');
				$data['content'] = 'umkm/master/produksi_umkm_form';				
				$this->load->view('theme/umkm', isset($data) ? $data : NULL);		
			}
			else
			{
				
				
				
				$kirim['KD_LEMBAGA'] = $kode;
				$kirim['TAHUN'] = $this->input->post('TAHUN');
				$kirim['KODE_KBLI'] = $this->input->post('KODE_KBLI');
				$kirim['KODE_KBLI_SUB'] = $this->input->post('KODE_KBLI_SUB');
				
				$kirim['KLPK_PRODUK_SATU'] = $this->input->post('KLPK_PRODUK_SATU');
				$kirim['JNS_PRODUK_SATU'] = $this->input->post('JNS_PRODUK_SATU');
				$kirim['DESC_PRODUK_SATU'] = $this->input->post('DESC_PRODUK_SATU');
				$kirim['Kapasitas_Produksi_SATU'] = $this->input->post('Kapasitas_Produksi_SATU');
				$kirim['Volume_Produksi_SATU'] = $this->input->post('Volume_Produksi_SATU');
				$kirim['Nilai_Produksi_SATU'] = $this->input->post('Nilai_Produksi_SATU');
				$kirim['Jenis_Bahan_Baku_Utama_SATU'] = $this->input->post('Jenis_Bahan_Baku_Utama_SATU');
				$kirim['Volume_Bahan_Baku_Utama_SATU'] = $this->input->post('Volume_Bahan_Baku_Utama_SATU');
				$kirim['Nilai_Bahan_Baku_Utama_SATU'] = $this->input->post('Nilai_Bahan_Baku_Utama_SATU');
				$kirim['Jenis_Energi_SATU'] = $this->input->post('Jenis_Energi_SATU');
				$kirim['Volume_Penggunaan_Energi_SATU'] = $this->input->post('Volume_Penggunaan_Energi_SATU');
				$kirim['Nilai_Penggunaan_Energi_SATU'] = $this->input->post('Nilai_Penggunaan_Energi_SATU');
				
				$kirim['KLPK_PRODUK_DUA'] = $this->input->post('KLPK_PRODUK_DUA');
				$kirim['JNS_PRODUK_DUA'] = $this->input->post('JNS_PRODUK_DUA');
				$kirim['DESC_PRODUK_DUA'] = $this->input->post('DESC_PRODUK_DUA');
				$kirim['Kapasitas_Produksi_DUA'] = $this->input->post('Kapasitas_Produksi_DUA');
				$kirim['Volume_Produksi_DUA'] = $this->input->post('Volume_Produksi_DUA');
				$kirim['Nilai_Produksi_DUA'] = $this->input->post('Nilai_Produksi_DUA');
				$kirim['Jenis_Bahan_Baku_Utama_DUA'] = $this->input->post('Jenis_Bahan_Baku_Utama_DUA');
				$kirim['Volume_Bahan_Baku_Utama_DUA'] = $this->input->post('Volume_Bahan_Baku_Utama_DUA');
				$kirim['Nilai_Bahan_Baku_Utama_DUA'] = $this->input->post('Nilai_Bahan_Baku_Utama_DUA');
				$kirim['Jenis_Energi_DUA'] = $this->input->post('Jenis_Energi_DUA');
				$kirim['Volume_Penggunaan_Energi_DUA'] = $this->input->post('Volume_Penggunaan_Energi_DUA');
				$kirim['Nilai_Penggunaan_Energi_DUA'] = $this->input->post('Nilai_Penggunaan_Energi_DUA');
				
				
				
				if ($id)
				{				
					$kirim['UPDATED'] = date('Y-m-d',strtotime('NOW'));						
					$this->db->where('ID',$id);
					$this->db->update('umkm_produksi', $kirim);
					$this->session->set_flashdata('message', 'Okey, Data Sudah Ter Update');	
				}
				else
				{					
					$kirim['CREATED'] = date('Y-m-d',strtotime('NOW'));											
					$this->db->insert('umkm_produksi', $kirim);	
					$this->session->set_flashdata('message', 'Okey, Data Sudah Tersimpan');		
					
				}					
				redirect ('umkm/admin/detail_produksi/'.$kode,'refresh');						
			}		
		
	}
	function delete_umkm_produksi($kode=false,$id=false)
	{					
			if($id)
			{			
				$this->db->delete('umkm_produksi',array('ID'=>$id));
				$this->session->set_flashdata('message', 'Okey, Data Berhasil Dihapus.....');			
				redirect('umkm/admin/detail_produksi/'.$kode);				
			}
			else
			{					
				echo "<script>
				alert('ALSERT');
				window.location.href='umkm/admin/detail_produksi/".$kode."';
				</script>";
			}			
	}	
	
	public function detail_pemasaran($id=false)
	{	
		$unit = $this->session->userdata('unit');
		$data['username'] = $unit;
		$data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');
		
		$detail_data = $this->db->query('select * from umkm_kelembagaan where ID = "'.$id.'"');
		$data['detail_umkm'] = $detail_data->row();	
		$detail_umkm = $detail_data->row();	
		
				$data['title'] = 'UMKM : Usaha Mikro Kecil dan Menengah';	
				$data['menu'] = 'd_master';
				$data['sub_menu'] = 'umkm_lembaga';	
				$data['skpd'] = $unit;
				$data['nav_admin'] = 'theme/2016/nav_admin';	
				$data['nav_admin_content'] = 'umkm/nav_admin';				
				$data['skpd_nama'] = $this->db->query("select nama_unit from unit_profiles where unit_id = '".$unit."'")->row('nama_unit');
				$data['content'] = 'umkm/master/pemasaran_umkm';				
				$this->load->view('theme/umkm', isset($data) ? $data : NULL);	
    }	
	
	function detail_pemasaran_list($id=false)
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
				$where = array('KD_LEMBAGA' => $id);
				$data['total'] =  $this->admin_model->ms_list('umkm_pemasaran',$where,$like,'ID')->num_rows();
				$this->db->limit($this->limit, $offset);
				$data['list'] = $this->admin_model->ms_list('umkm_pemasaran',$where,$like,'ID')->result();		
				
									
				$data['page'] =  $page;
				$data['offset'] =  $offset;
				$data['limit'] =  $this->limit;
				$this->load->view('umkm/master/pemasaran_umkm_list',  $data);	
	}
	public function form_umkm_pemasaran($kode=false,$id=false)
	{			
			$unit = $this->session->userdata('unit');
				
			$master_umkm = $this->db->query('SELECT * FROM umkm_kelembagaan where ID = "'.$kode.'"');	
			$data['detail_umkm'] = $master_umkm->row();	
			$this->form_validation->set_rules('TAHUN', 'TAHUN', 'required');
			$this->form_validation->set_rules('Kelompok_Produk', 'Kelompok_Produk', 'required');
			$this->form_validation->set_rules('Jenis_Produk', 'Jenis_Produk', 'required');
			
			
			
			
				if($id)
				{
					$data['umkm'] = $this->db->query("SELECT * FROM umkm_pemasaran WHERE ID = '".$id."'")->row();												
				}
				else
				{
					$data['umkm'] = $this->admin_model->get_field('umkm_pemasaran');					
				}		
				
				
			$data['message'] = validation_errors();
			if ($this->form_validation->run() === FALSE)
			{					
				$data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');					
				
				$data['title'] = 'UMKM : Usaha Mikro Kecil dan Menengah';	
				$data['menu'] = 'd_master';
				$data['sub_menu'] = 'umkm_lembaga';	
				$data['skpd'] = $unit;
				$data['nav_admin'] = 'theme/2016/nav_admin';	
				$data['nav_admin_content'] = 'umkm/nav_admin';				
				$data['skpd_nama'] = $this->db->query("select nama_unit from unit_profiles where unit_id = '".$unit."'")->row('nama_unit');
				$data['content'] = 'umkm/master/pemasaran_umkm_form';				
				$this->load->view('theme/umkm', isset($data) ? $data : NULL);		
			}
			else
			{
				
				
				
				$kirim['KD_LEMBAGA'] = $kode;
				$kirim['TAHUN'] = $this->input->post('TAHUN');
				$kirim['Kelompok_Produk'] = $this->input->post('Kelompok_Produk');
				$kirim['Jenis_Produk'] = $this->input->post('Jenis_Produk');
				$kirim['Area_Pemasaran'] = $this->input->post('Area_Pemasaran');
				$kirim['Volume_Penjualan'] = $this->input->post('Volume_Penjualan');
				$kirim['Nilai_Penjualan'] = $this->input->post('Nilai_Penjualan');			
				
				if ($id)
				{				
					$kirim['UPDATED'] = date('Y-m-d',strtotime('NOW'));						
					$this->db->where('ID',$id);
					$this->db->update('umkm_pemasaran', $kirim);
					$this->session->set_flashdata('message', 'Okey, Data Sudah Ter Update');	
				}
				else
				{					
					$kirim['CREATED'] = date('Y-m-d',strtotime('NOW'));											
					$this->db->insert('umkm_pemasaran', $kirim);	
					$this->session->set_flashdata('message', 'Okey, Data Sudah Tersimpan');		
					
				}					
				redirect ('umkm/admin/detail_pemasaran/'.$kode,'refresh');						
			}		
		
	}
	function delete_umkm_pemasaran($kode=false,$id=false)
	{					
			if($id)
			{			
				$this->db->delete('umkm_pemasaran',array('ID'=>$id));
				$this->session->set_flashdata('message', 'Okey, Data Berhasil Dihapus.....');			
				redirect('umkm/admin/detail_pemasaran/'.$kode);				
			}
			else
			{					
				echo "<script>
				alert('ALSERT');
				window.location.href='umkm/admin/detail_pemasaran/".$kode."';
				</script>";
			}			
	}	
	
	public function detail_tenaga_kerja($id=false)
	{	
		$unit = $this->session->userdata('unit');
		$data['username'] = $unit;
		$data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');
		
		$detail_data = $this->db->query('select * from umkm_kelembagaan where ID = "'.$id.'"');
		$data['detail_umkm'] = $detail_data->row();	
		$detail_umkm = $detail_data->row();	
		
				$data['title'] = 'UMKM : Usaha Mikro Kecil dan Menengah';	
				$data['menu'] = 'd_master';
				$data['sub_menu'] = 'umkm_lembaga';	
				$data['skpd'] = $unit;
				$data['nav_admin'] = 'theme/2016/nav_admin';	
				$data['nav_admin_content'] = 'umkm/nav_admin';				
				$data['skpd_nama'] = $this->db->query("select nama_unit from unit_profiles where unit_id = '".$unit."'")->row('nama_unit');
				$data['content'] = 'umkm/master/tenaga_kerja_umkm';				
				$this->load->view('theme/umkm', isset($data) ? $data : NULL);	
    }	
	
	function detail_tenaga_kerja_list($id=false)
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
				$where = array('KD_LEMBAGA' => $id);
				$data['total'] =  $this->admin_model->ms_list('umkm_tenaga_kerja',$where,$like,'ID')->num_rows();
				$this->db->limit($this->limit, $offset);
				$data['list'] = $this->admin_model->ms_list('umkm_tenaga_kerja',$where,$like,'ID')->result();		
				
									
				$data['page'] =  $page;
				$data['offset'] =  $offset;
				$data['limit'] =  $this->limit;
				$this->load->view('umkm/master/tenaga_kerja_umkm_list',  $data);	
	}
	public function form_umkm_tenaga_kerja($kode=false,$id=false)
	{			
			$unit = $this->session->userdata('unit');
				
			$master_umkm = $this->db->query('SELECT * FROM umkm_kelembagaan where ID = "'.$kode.'"');	
			$data['detail_umkm'] = $master_umkm->row();	
			$this->form_validation->set_rules('TAHUN', 'TAHUN', 'required');
			$this->form_validation->set_rules('TNG_L', 'TNG_L', 'required');
			$this->form_validation->set_rules('TNG_P', 'TNG_P', 'required');
			
			
			
			
				if($id)
				{
					$data['umkm'] = $this->db->query("SELECT * FROM umkm_tenaga_kerja WHERE ID = '".$id."'")->row();												
				}
				else
				{
					$data['umkm'] = $this->admin_model->get_field('umkm_tenaga_kerja');					
				}		
				
				
			$data['message'] = validation_errors();
			if ($this->form_validation->run() === FALSE)
			{					
				$data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');					
				
				$data['title'] = 'UMKM : Usaha Mikro Kecil dan Menengah';	
				$data['menu'] = 'd_master';
				$data['sub_menu'] = 'umkm_lembaga';	
				$data['skpd'] = $unit;
				$data['nav_admin'] = 'theme/2016/nav_admin';	
				$data['nav_admin_content'] = 'umkm/nav_admin';				
				$data['skpd_nama'] = $this->db->query("select nama_unit from unit_profiles where unit_id = '".$unit."'")->row('nama_unit');
				$data['content'] = 'umkm/master/tenaga_kerja_umkm_form';				
				$this->load->view('theme/umkm', isset($data) ? $data : NULL);		
			}
			else
			{
				
				
				
				$kirim['KD_LEMBAGA'] = $kode;
				$kirim['TAHUN'] = $this->input->post('TAHUN');
				$kirim['TNG_L'] = $this->input->post('TNG_L');
				$kirim['TNG_P'] = $this->input->post('TNG_P');
				$kirim['JML_BPJS_NAKER'] = $this->input->post('JML_BPJS_NAKER');
				$kirim['JML_Tidak_Lulus'] = $this->input->post('JML_Tidak_Lulus');
				$kirim['JML_SD'] = $this->input->post('JML_SD');
					$kirim['JML_SLTP'] = $this->input->post('JML_SLTP');
						$kirim['JML_SLTA'] = $this->input->post('JML_SLTA');
							$kirim['JML_Diploma'] = $this->input->post('JML_Diploma');
								$kirim['JML_Sarjana'] = $this->input->post('JML_Sarjana');
									$kirim['JML_Diatas_Sarjana'] = $this->input->post('JML_Diatas_Sarjana');			
				
				if ($id)
				{				
					$kirim['UPDATED'] = date('Y-m-d',strtotime('NOW'));						
					$this->db->where('ID',$id);
					$this->db->update('umkm_tenaga_kerja', $kirim);
					$this->session->set_flashdata('message', 'Okey, Data Sudah Ter Update');	
				}
				else
				{					
					$kirim['CREATED'] = date('Y-m-d',strtotime('NOW'));											
					$this->db->insert('umkm_tenaga_kerja', $kirim);	
					$this->session->set_flashdata('message', 'Okey, Data Sudah Tersimpan');		
					
				}					
				redirect ('umkm/admin/detail_tenaga_kerja/'.$kode,'refresh');						
			}		
		
	}
	function delete_umkm_tenaga_kerja($kode=false,$id=false)
	{					
			if($id)
			{			
				$this->db->delete('umkm_tenaga_kerja',array('ID'=>$id));
				$this->session->set_flashdata('message', 'Okey, Data Berhasil Dihapus.....');			
				redirect('umkm/admin/detail_tenaga_kerja/'.$kode);				
			}
			else
			{					
				echo "<script>
				alert('ALSERT');
				window.location.href='umkm/admin/detail_tenaga_kerja/".$kode."';
				</script>";
			}			
	}	
	
	// PEMERINTAH
	public function detail_fasilitas_pemerintah($id=false)
	{	
		$unit = $this->session->userdata('unit');
		$data['username'] = $unit;
		$data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');
		
		$detail_data = $this->db->query('select * from umkm_kelembagaan where ID = "'.$id.'"');
		$data['detail_umkm'] = $detail_data->row();	
		$detail_umkm = $detail_data->row();	
		
				$data['title'] = 'UMKM : Usaha Mikro Kecil dan Menengah';	
				$data['menu'] = 'd_master';
				$data['sub_menu'] = 'umkm_lembaga';	
				$data['skpd'] = $unit;
				$data['nav_admin'] = 'theme/2016/nav_admin';	
				$data['nav_admin_content'] = 'umkm/nav_admin';				
				$data['skpd_nama'] = $this->db->query("select nama_unit from unit_profiles where unit_id = '".$unit."'")->row('nama_unit');
				$data['content'] = 'umkm/master/fasilitas_pemerintah_umkm';				
				$this->load->view('theme/umkm', isset($data) ? $data : NULL);	
    }	
	
	function detail_fasilitas_pemerintah_list($id=false)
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
				$where = array('KD_LEMBAGA' => $id);
				$data['total'] =  $this->admin_model->ms_list('umkm_fasilitas_pemerintah',$where,$like,'ID')->num_rows();
				$this->db->limit($this->limit, $offset);
				$data['list'] = $this->admin_model->ms_list('umkm_fasilitas_pemerintah',$where,$like,'ID')->result();		
				
									
				$data['page'] =  $page;
				$data['offset'] =  $offset;
				$data['limit'] =  $this->limit;
				$this->load->view('umkm/master/fasilitas_pemerintah_umkm_list',  $data);	
	}
	public function form_umkm_fasilitas_pemerintah($kode=false,$id=false)
	{			
			$unit = $this->session->userdata('unit');
				
			$master_umkm = $this->db->query('SELECT * FROM umkm_kelembagaan where ID = "'.$kode.'"');	
			$data['detail_umkm'] = $master_umkm->row();	
			$this->form_validation->set_rules('TAHUN', 'TAHUN', 'required');
			$this->form_validation->set_rules('Pelatihan', 'Pelatihan', 'required');
			$this->form_validation->set_rules('Pendampingan', 'Pendampingan', 'required');
			
			
			
			
				if($id)
				{
					$data['umkm'] = $this->db->query("SELECT * FROM umkm_fasilitas_pemerintah WHERE ID = '".$id."'")->row();												
				}
				else
				{
					$data['umkm'] = $this->admin_model->get_field('umkm_fasilitas_pemerintah');					
				}		
				
				
			$data['message'] = validation_errors();
			if ($this->form_validation->run() === FALSE)
			{					
				$data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');					
				
				$data['title'] = 'UMKM : Usaha Mikro Kecil dan Menengah';	
				$data['menu'] = 'd_master';
				$data['sub_menu'] = 'umkm_lembaga';	
				$data['skpd'] = $unit;
				$data['nav_admin'] = 'theme/2016/nav_admin';	
				$data['nav_admin_content'] = 'umkm/nav_admin';				
				$data['skpd_nama'] = $this->db->query("select nama_unit from unit_profiles where unit_id = '".$unit."'")->row('nama_unit');
				$data['content'] = 'umkm/master/fasilitas_pemerintah_umkm_form';				
				$this->load->view('theme/umkm', isset($data) ? $data : NULL);		
			}
			else
			{
				
				
				
				$kirim['KD_LEMBAGA'] = $kode;
				$kirim['TAHUN'] = $this->input->post('TAHUN');
				$kirim['Pelatihan'] = $this->input->post('Pelatihan');
				$kirim['Pendampingan'] = $this->input->post('Pendampingan');
				$kirim['Perijinan'] = $this->input->post('Perijinan');
				$kirim['Sertifikasi'] = $this->input->post('Sertifikasi');
				$kirim['Fasilitasi_Lainnya'] = $this->input->post('Fasilitasi_Lainnya');
							
				
				if ($id)
				{				
					$kirim['UPDATED'] = date('Y-m-d',strtotime('NOW'));						
					$this->db->where('ID',$id);
					$this->db->update('umkm_fasilitas_pemerintah', $kirim);
					$this->session->set_flashdata('message', 'Okey, Data Sudah Ter Update');	
				}
				else
				{					
					$kirim['CREATED'] = date('Y-m-d',strtotime('NOW'));											
					$this->db->insert('umkm_fasilitas_pemerintah', $kirim);	
					$this->session->set_flashdata('message', 'Okey, Data Sudah Tersimpan');		
					
				}					
				redirect ('umkm/admin/detail_fasilitas_pemerintah/'.$kode,'refresh');						
			}		
		
	}
	function delete_umkm_fasilitas_pemerintah($kode=false,$id=false)
	{					
			if($id)
			{			
				$this->db->delete('umkm_fasilitas_pemerintah',array('ID'=>$id));
				$this->session->set_flashdata('message', 'Okey, Data Berhasil Dihapus.....');			
				redirect('umkm/admin/detail_fasilitas_pemerintah/'.$kode);				
			}
			else
			{					
				echo "<script>
				alert('ALSERT');
				window.location.href='umkm/admin/detail_fasilitas_pemerintah/".$kode."';
				</script>";
			}			
	}	
	
	// PDF
	function data_umkm_pdf($id=false)
	{
		$data['umkm_kelembagaan'] = $this->admin_model->set_table_id($id)->row();
		$data['umkm_klasifikasi'] = $this->db->query("SELECT * FROM umkm_klasifikasi WHERE KD_LEMBAGA = '".$id."'")->result();
		$data['umkm_produksi'] = $this->db->query("SELECT * FROM umkm_produksi WHERE KD_LEMBAGA = '".$id."'")->result();
		$data['umkm_pemasaran'] = $this->db->query("SELECT * FROM umkm_pemasaran WHERE KD_LEMBAGA = '".$id."'")->result();
		$data['umkm_tenaga_kerja'] = $this->db->query("SELECT * FROM umkm_tenaga_kerja WHERE KD_LEMBAGA = '".$id."'")->result();
		$data['umkm_fasilitas_pemerintah'] = $this->db->query("SELECT * FROM umkm_fasilitas_pemerintah WHERE KD_LEMBAGA = '".$id."'")->result();
		$this->load->view('umkm/laporan/umkm_data_pdf',$data);
	}
	
	}?>