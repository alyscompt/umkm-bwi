
<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Tes extends CI_Controller {

	private $error =array();
    function __construct()
    {
        parent::__construct();
	}

	public function index()
	{
		
		$data['main_content'] = 'tes';
		$data['title'] = 'Home';
	
		$this->load->view('main_template', $data);		
		
	}

	public function cal()
	{
		
		$data['main_content'] = 'tes';
		$data['title'] = 'Home';
	
		$this->load->view('tes/cal', $data);		
		
	}
	
	public function event()
	{	
 	$sql = "SELECT event_id, parent_id, title, start, end FROM events";	
	$query = $this->db->query($sql)->result();
	
 	echo json_encode($query );
 
	}
	
	public function add_event()
	{	
		$title = $_POST['title']; 
		$start_date = $_POST['event-date'];
		$weekday = date('N', strtotime($start_date));
		$start_time = $_POST['start-time'];
		$end_time = $_POST['end-time'];
		$start = $start_date . " " . $start_time; 
		$end = $start_date . " " . $end_time;
	
		if (!isset($_POST['repeats'])) 
		{
				$repeats = 0;
				$repeat_freq = 0;	
				$a['title']= $title ;
				$a['start_date']= $start_date;
				$a['start_time']= $start_time;
				$a['end_time']= $end_time;
				$a['repeats']= $repeats;
				$a['repeat_freq']= $repeat_freq;
				
				$this->db->insert('events_parent',$a);
				$last_id = $this->db->insert_id();
				
				$b['parent_id']= $last_id ;
				$b['title']= $title ;
				$b['start']= $start ;
				$b['end']= $end ;
	
				$this->db->insert('events',$b);
		
		}else{
				$repeats = $_POST['repeats'];
				$repeat_freq = $_POST['repeat-freq'];
				$until = (365/$repeat_freq);
				if ($repeat_freq == 1){
					$weekday = 0;
				}
	
				$a['title']= $title ;
				$a['start_date']= $start_date;
				$a['start_time']= $start_time;
				$a['end_time']= $end_time;
				$a['repeats']= $repeats;
				$a['repeat_freq']= $repeat_freq;
				
				$this->db->insert('events_parent',$a);
				$last_id = $this->db->insert_id();
	
	
	
		
					for($x = 0; $x <$until; $x++){
	
						$start_date = strtotime($start . '+' . $repeat_freq . 'DAYS');
						$end_date = strtotime($end . '+' . $repeat_freq . 'DAYS');
						$start = date("Y-m-d H:i", $start_date);
						$end = date("Y-m-d H:i", $end_date);
						
						$b['parent_id']= $last_id ;
						$b['title']= $title ;
						$b['start']= $start ;
						$b['end']= $end ;
						$this->db->insert('events',$b);					
						
					}
		
		}
 
	}	
	
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */