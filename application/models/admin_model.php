<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Admin_model extends CI_Model {

	public function __construct() {
		parent::__construct();
	}
	
	function get_menu_list(){
		
		$this->db->select('*');		
		return $this->db->get('navigations');
	}
	
	function get_menu_id($id){
		
		$this->db->select('*');		
		$this->db->where('id',$id);		
		return $this->db->get('navigations');
	}	
	
	
	function get_menu_item_list($id){
		
		$this->db->select('*');	
		$this->db->where('navigation_id',$id);	
		return $this->db->get('navigation_items');
	}
	
	function get_menu_item_id($nav,$id){
		
		$this->db->select('*');	
		$this->db->where('navigation_id',$nav);	
		$this->db->where('id',$id);	
		return $this->db->get('navigation_items');
	}	
	
	function get_page()
	{
		$K=$this->db->query("select * from page");
			$data[''] = '';
			foreach ($K->result_array() as $row)
			{
				$data[$row['id']] = $row['title'];
			}

		$K->free_result();
		return $data;
	} 

	function get_parent_menu($nav)
	{
		$K=$this->db->query("select * from navigation_items where navigation_id = ".$nav);
			$data['0'] = '';
			foreach ($K->result_array() as $row)
			{
				$data[$row['id']] = $row['title'];
			}

		$K->free_result();
		return $data;
	} 
}
	
