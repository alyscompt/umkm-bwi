<?php if (!defined('BASEPATH'))
	exit('No direct script access allowed');
class Home_model extends CI_Model
{
	function __construct()
	{
		parent::__construct();
	}

	function countUmkm()
	{
		return $this->db->query("select 
			count(umkm_kelembagaan.ID) as total, 
			count(CASE WHEN umkm_kelembagaan.STATUS_USAHA = '1' THEN 1 END) as aktif,
			count(CASE WHEN umkm_kelembagaan.STATUS_USAHA = '2' THEN 1 END) as tidak_aktif
			from umkm_kelembagaan")->result_object()[0];
	}
	function listKBLI()
	{
		return $this->db->query("select * from umkm_kbli_2015 order by JUDUL")->result_object();
	}

	function dataSebaran($id=null)
	{	$q='';
		if($id == 'all'){
			$q="";
		}else{
			$q=" and uk.KODE_KBLI = '$id'";
		}
		return $this->db->query("SELECT  CONCAT(
        UPPER(SUBSTRING(vk.NAMA_KEC, 1, 1)),
        LOWER(SUBSTRING(vk.NAMA_KEC, 2)) )as nama_kec, vk.NO_KEC,
		(select count(uk.ID) from umkm_kelembagaan as uk WHERE uk.NO_KEC=vk.NO_KEC $q) as jml_umkm
		FROM v_kecamatan vk order by vk.NAMA_KEC asc")->result_object();

	}

	function topList($limit){
		$res = $this->db->query("select kb.JUDUL, (select count(uk.ID) from umkm_kelembagaan as uk where uk.KODE_KBLI=kb.ID) as jml_umkm from umkm_kbli_2015 as kb ORDER BY jml_umkm desc LIMIT $limit")->result_object();
		return $res;	
	}
	function ms_list($table, $where, $like, $order)
	{
		$this->db->select('*');
		if ($where) {
			$this->db->where($where);
		}
		if ($like) {
			$this->db->like($like);
		}
		$this->db->order_by($order, 'ASC');
		return $this->db->get($table);

	}

	function get_active_table($table, $field1, $field2)
	{
		$K = $this->db->query("select * from $table ORDER BY $field1 ASC");
		$data[''] = '- Pilih -';
		foreach ($K->result_array() as $row) {
			$data[$row[$field1]] = $row[$field2];
		}

		$K->free_result();
		return $data;
	}
} ?>