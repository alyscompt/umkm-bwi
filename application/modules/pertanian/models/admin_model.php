
<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Admin_model extends CI_Model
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
	function set_table_id($table,$order,$id)
	{
		$this->db->select('*');			
		if($id != null)
			$this->db->where($id);
		$this->db->order_by($order,'DESC');
		return $this->db->get($table);	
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
	function tambah_input_pertanian($dataarray)
    {
        for($i=1;$i<count($dataarray);$i++){
            $data = array(
				'KODE_PROD'=>$dataarray[$i]['KODE_PROD'],
                'KODE_KMD'=>$dataarray[$i]['KODE_KMD'],
				'NO_KEC'=>$dataarray[$i]['NO_KEC'],
				'BULAN'=>$dataarray[$i]['BULAN'],
				'TAHUN'=>$dataarray[$i]['TAHUN'],
                'NAMA_KOMODITAS'=>$dataarray[$i]['NAMA_KOMODITAS'],				
				'LUAS_PANEN'=>$dataarray[$i]['LUAS_PANEN'],
				'PROVITAS'=>$dataarray[$i]['PROVITAS'],
				'PRODUKSI'=>$dataarray[$i]['PRODUKSI'],				
				'CREATED'=>$dataarray[$i]['CREATED'],				
				'SKPD_UNIT'=>$dataarray[$i]['SKPD_UNIT']
            );
            $this->db->insert('distan_input_data', $data);
        }
    }

}?>