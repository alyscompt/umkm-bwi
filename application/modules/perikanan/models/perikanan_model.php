<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Perikanan_model extends CI_Model
{
	function __construct()
	{
		parent::__construct();
	}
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
	function set_produk_id($id)
	{
		$this->db->select('a.*');			
		if($id != null)
			$this->db->where('a.ID',$id);
		$this->db->order_by('a.ID','DESC');
		return $this->db->get('disla_komuditi as a');	
	}

	function option_skpd()
	{
		
		$K=$this->db->query("select * from appl_unit_kerja");

		$data[''] = '';
		foreach ($K->result_array() as $row)
		{
			$data[$row['kode_unit']] = $row['nama_unit'];
		}

		$K->free_result();
		return $data;
	
	}
	function set_sub_produk_id($id)
	{
		$this->db->select('a.*');			
		if($id != null)
			$this->db->where('a.ID',$id);
		$this->db->order_by('a.ID','DESC');
		return $this->db->get('disla_sub_komuditi as a');	
	}
	function set_input_komuditas_id($id)
	{
		$this->db->select('a.*');			
		if($id != null)
			$this->db->where('a.ID',$id);
		$this->db->order_by('a.ID','DESC');
		return $this->db->get('disla_input_data as a');	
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
	function get_active_table_where($table,$field1,$field2,$kode,$kode_isi)
	{
		$K=$this->db->query("select * from $table where $kode = $kode_isi ORDER BY $field1 ASC");
			$data[''] = '- Pilih -';
			foreach ($K->result_array() as $row)
			{
				$data[$row[$field1]] = $row[$field2];
			}

		$K->free_result();
		return $data;
	} 
	
	function tambah_pegawai($dataarray)
    {
        for($i=1;$i<count($dataarray);$i++){
            $data = array(
                'id_pegawai'=>$dataarray[$i]['id_pegawai'],
                'nama'=>$dataarray[$i]['nama'],
				'tempat_lahir'=>$dataarray[$i]['tempat_lahir'],
				'tanggal_lahir'=>$dataarray[$i]['tanggal_lahir'],
				'no_kec'=>$dataarray[$i]['no_kec'],
				'CREATED'=>$dataarray[$i]['CREATED'],
				'BULAN'=>$dataarray[$i]['BULAN'],
				'TAHUN'=>$dataarray[$i]['TAHUN'],
				'KODE_VAR'=>$dataarray[$i]['KODE_VAR']
            );
            $this->db->insert('pegawai', $data);
        }
    }
	function tambah_input_perikanan($dataarray)
    {
        for($i=1;$i<count($dataarray);$i++){
            $data = array(
                'KODE_KMD'=>$dataarray[$i]['KODE_KMD'],
                'NAMA_KOMODITAS'=>$dataarray[$i]['NAMA_KOMODITAS'],
				'PRODUKSI'=>$dataarray[$i]['PRODUKSI'],
				'HARGA_KG'=>$dataarray[$i]['HARGA_KG'],
				'NIL_PRODUKSI'=>$dataarray[$i]['NIL_PRODUKSI'],
				'NO_KEC'=>$dataarray[$i]['NO_KEC'],
				'BULAN'=>$dataarray[$i]['BULAN'],
				'TAHUN'=>$dataarray[$i]['TAHUN'],
				'CREATED'=>$dataarray[$i]['CREATED'],
				'KODE_PROD'=>$dataarray[$i]['KODE_PROD'],
				'SKPD_UNIT'=>$dataarray[$i]['SKPD_UNIT']
            );
            $this->db->insert('disla_input_data', $data);
        }
    }
	
   
   function max_kode($table,$kode,$alias)
   {
   		$query = $this->db->query("SELECT MAX(RIGHT($kode,2))+1 AS $alias FROM $table");
		return $query;
   }
   
   function max_kode_komuditas($table,$kode,$where,$where_kode)
    {
        $q = $this->db->query("select MAX(RIGHT($kode,4)) as alias from $table where $where = $where_kode");
        $kd = "";
        if($q->num_rows()>0)
        {
            foreach($q->result() as $k)
            {
                $tmp = ((int)$k->alias)+1;
                $kd = sprintf("%04s", $tmp);
            }
        }
        else
        {
            $kd = "0001";
        }
        return "".$kd;
    }
	 function max_kode_produksi($table,$kode,$where,$where_kode)
    {
        $q = $this->db->query("select MAX(LEFT($kode,4)) as alias from $table where $where = $where_kode");
        $kd = "";
        if($q->num_rows()>0)
        {
            foreach($q->result() as $k)
            {
                $tmp = ((int)$k->alias)+1;
                $kd = sprintf("%04s", $tmp);
            }
        }
        else
        {
            $kd = "0001";
        }
        return "".$kd;
    }
   
   
   
   
   
   
   
   
   
   
   
}?>