<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Siup
{
	public function __construct() {
        // kode
    }
    function Siup()
    {
        $this->CI =& get_instance();
    }
	
	function nama_user()
    {		
		$id =  $this->CI->session->userdata('user_id');
		$nama = $this->CI->db->query('select * from users 
		LEFT JOIN unit_profiles ON unit_profiles.unit_id = users.unit
		where users.id = "'.$id.'"')->row('username');
		return $nama;
    }
	function nama_team()
    {		
		$id =  $this->CI->session->userdata('user_id');
		$nama = $this->CI->db->query('select * from users 
		LEFT JOIN umkm_team ON umkm_team.ID = users.team
		where users.id = "'.$id.'"')->row('KET');
		return $nama;
    }	
	
	function id_user()
    {		
		$id =  $this->CI->session->userdata('user_id');
		$nama = $this->CI->db->query('select * from users 		
		where users.id = "'.$id.'"')->row('unit');
		return $nama;
    }	
	
	function nama_jabstr()
    {		
		$id =  $this->CI->session->userdata('user_id');
		$nama = $this->CI->db->query('SELECT * FROM `groups` 
		LEFT JOIN `users_groups` ON users_groups.`group_id` = groups.id
		WHERE users_groups.`user_id` = "'.$id.'"')->row('description');
		return $nama;
    }	
	
	function company_user()
    {		
		$id =  $this->CI->session->userdata('user_id');
		$nama = $this->CI->db->query('select * from users 
		LEFT JOIN unit_profiles ON unit_profiles.unit_id = users.unit
		where users.id = "'.$id.'"')->row('alias');
		return $nama;
    }
	function company_user_detail()
    {		
		$id =  $this->CI->session->userdata('user_id');
		$nama = $this->CI->db->query('select * from users 
		LEFT JOIN unit_profiles ON unit_profiles.unit_id = users.unit
		where users.id = "'.$id.'"')->row('nama_unit');
		return $nama;
    }
	
   
	
}