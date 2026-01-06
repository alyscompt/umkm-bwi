<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Admin_model extends CI_Model
{	 
	private $table = '`27_11_umkm_data_blok_1`';

private $column_order = array(
    null,
    'id_data_badan_usaha','provinsi','kabupaten','kecamatan','kelurahan',
    'nama_lengkap_perusahaan','nama_komersil','tempat_usaha','alamat_usaha',
    'no_rt','no_rw','kode_pos','ponsel','telp_ext','email','website',
    'latitude','longitude','kegiatan_utama','produk_utama','kategori',
    'kode_kbli','status_badan_usaha','nib','modal_usaha','npwp_usaha',
    'tanggal_beroperasi','skala_usaha','nama_pemilik','jenis_kelamin',
    'disabilitas','tanggal_lahir','status_pengusaha','nik','npwp',
    'alamat_usaha_ktp','email_pengusaha','nomor_telp','nomor_wa',
    'pendidikan','keanggotaan_koperasi','jenis_koperasi','pekerjaan_lain',
    'pekerjaan','laporan_status','laporan_uraian','laporan_rupiah',
    'created_at','updated_at'
);


private $column_search = array(
    'nama_lengkap_perusahaan','nama_komersil','kategori','produk_utama',
    'kegiatan_utama','provinsi','kabupaten','kecamatan','kelurahan',
    'email','ponsel','nomor_wa','nama_pemilik','nik','npwp','status_badan_usaha'
);

private $order = array('id_data_badan_usaha' => 'DESC');



	function __construct()
	{
		parent::__construct();
	}

	public function count_all()
	{
		return $this->db->count_all($this->table);
	}


	public function count_group($column, $limit=10)
{
    $this->db->select("$column as group_name, COUNT(*) as `count`");
    $this->db->from($this->table);
    $this->db->group_by($column);
    $this->db->order_by('count','DESC');
    $this->db->limit($limit);
    return $this->db->get()->result_array();
}



	public function get_recent($limit=10)
	{
	return $this->db->order_by('id_data_badan_usaha','DESC')->limit($limit)->get($this->table)->result();
	}


	public function get($id){
	return $this->db->where('id_data_badan_usaha',$id)->get($this->table)->row();
	}


	
	private function _get_datatables_query()
{
    $this->db->from($this->table);

    // ======================================
    // 1. GLOBAL SEARCH
    // ======================================

    $search = $this->input->post('search');
    $search_value = '';

    if (is_array($search) && isset($search['value'])) {
        $search_value = trim($search['value']);
    } elseif (is_string($search)) {
        $search_value = trim($search);
    }

    if ($search_value !== '') {
        $this->db->group_start();
        foreach ($this->column_search as $idx => $column) {
            if ($idx === 0) {
                $this->db->like($column, $search_value);
            } else {
                $this->db->or_like($column, $search_value);
            }
        }
        $this->db->group_end();
    }

    // ======================================
    // 2. COLUMN ORDERING
    // ======================================

    $order = $this->input->post('order');

    if (is_array($order) && isset($order[0]['column'])) {
        $colIdx = intval($order[0]['column']);
        $dir = (isset($order[0]['dir']) && strtolower($order[0]['dir']) === 'asc') ? 'ASC' : 'DESC';

        // Pastikan index aman
        if (isset($this->column_order[$colIdx]) && $this->column_order[$colIdx] !== null) {
            $this->db->order_by($this->column_order[$colIdx], $dir);
        } else {
            // fallback
            $this->db->order_by(key($this->order), $this->order[key($this->order)]);
        }
    } 
    else {
        // default order
        if (!empty($this->order)) {
            $this->db->order_by(key($this->order), $this->order[key($this->order)]);
        }
    }
}



	public function get_datatables(){
	$this->_get_datatables_query();
	if ($this->input->post('length') != -1)
	$this->db->limit($this->input->post('length'), $this->input->post('start'));
	return $this->db->get()->result();
	}


	public function count_filtered(){
	$this->_get_datatables_query();
	return $this->db->get()->num_rows();
	}

	//// ------------- ////
	function ms_list($table,$where,$like,$order)
	{
		$this->db->select('*');
		if($where)
		{
			$this->db->where($where);
		}	
		if($like)
		{
			$this->db->like($like);
		}
		$this->db->order_by($order,'ASC');
		return $this->db->get($table);	

	}
	function get_active_table($table,$field1,$field2)
	{
		$K=$this->db->query("select * from $table ORDER BY $field1 ASC");
			$data[''] = '- Pilih -';
			foreach ($K->result_array() as $row)
			{
				$data[$row[$field1]] = $row[$field2];
			}

		$K->free_result();
		return $data;
	} 
	function get_active_table_dua($table,$field1,$field2,$field3)
	{
		$K=$this->db->query("select * from $table ORDER BY $field1 ASC");
			$data[''] = '- Pilih -';
			foreach ($K->result_array() as $row)
			{
				$data[$row[$field1]] = $row[$field2].' - '.$row[$field3];
			}

		$K->free_result();
		return $data;
	} 	
	function set_table_id($id)
	{
		$this->db->select('a.*,b.NAMA_KEL,c.NAMA_KEC,d.KET AS KAT_KBLI');	
		$this->db->join('setup_kel as b','b.NO_KEL = a.NO_KEL', 'left');
		$this->db->join('setup_kec as c','c.NO_KEC = a.NO_KEC', 'left');	
		$this->db->join('umkm_kbli_2015_detail as d','d.KODE_DETAIL = a.KODE_KBLI_SUB', 'left');			
		if($id != null)
		{
			$this->db->where('a.ID',$id);			
		}
		$this->db->order_by('a.ID','DESC');				
		return $this->db->get('umkm_kelembagaan as a');	
	}
	function get_field($table)
	{
			$fields = $this->db->list_fields($table);
			$all_obj = new stdClass;			
			foreach ($fields as $field)
			{
				$all_obj->$field = '';
			}			
			return $all_obj;
	}
	
	function get_kel($id)
	{
        $this->db->order_by("NO_KEL", "ASC");
        $this->db->where("NO_KEC", $id);
        $query = $this->db->get("v_unor_smart");
        if ($query->num_rows() > 0) return $query->result();              
    } 
	function get_kbli($id)
	{
        $this->db->order_by("ID", "ASC");
        $this->db->where("KODE_KBLI", $id);
        $query = $this->db->get("umkm_kbli_2015_detail");
        if ($query->num_rows() > 0) return $query->result();              
    } 
	function ms_produksi_list($where)
	{
		$this->db->select('a.*,b.KET AS JNS_KBLI');
		$this->db->join('umkm_kbli_2015_detail as b','b.KODE_DETAIL = a.KODE_KBLI_SUB', 'left');
			$this->db->where('a.KD_LEMBAGA',$where);
		
		
		$this->db->order_by('a.ID','ASC');
		return $this->db->get('umkm_produksi as a');
	}
}?>