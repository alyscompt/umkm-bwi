<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');


function cut_html_string($str, $limit = 100, $end_char = '') {
	if (trim($str) == '') return $str;
	
	$str = preg_replace( array("/\r|\n/","/\t/","/\s\s+/"), array(" "," "," "), strip_tags(trim($str)));
	

	if(strlen($str)>$limit){
		if(function_exists("mb_substr")) {
			$str = mb_substr($str, 0, $limit);
		} else {
			$str = substr($str, 0, $limit);
		}
		
		return rtrim($str).$end_char;
	} else {
		return $str;
	}
}



?>


<div class="panel panel-info ">
                        <div class="panel-heading">
                          <i class="glyphicon glyphicon-list-alt"></i>&nbsp; Berita Terkait
                        </div>
                        <div class="panel-body ">
						<div class="row">
<div class="col-sm-12"> 
<div class="row">
<div class="col-sm-4">    
<?php foreach($newsa as $row):?>
<em> <i class="glyphicon glyphicon-object-align-left"></i>&nbsp; <b><?php echo $row->nama_unit;?></b></em>  <br/>
<h6 style="text-transform:uppercase"><?php echo anchor('ekonomi/main/detail_news/'.$row->ID.'/'.url_title($row->JUDUL, 'dash', TRUE).'.html',cut_html_string($row->JUDUL,40,'....'),'data-pjax');?></h6>

               <?php if($row->image){?><img  src="<?php echo base_url('assets/image/thumb/'.$row->image);?>" align="left" style="padding-right:4px; width:100px; height:75px"> 
				<?php }else{?>
                <?php }?>
          

            <div align="justify">
                   <?php 

				  $isia = $row->ISI_BERITA;
				   
				   if($row->image){
				   $isib = cut_html_string($isia,115,'   ....'); 
				   }else{
				   
				   $isib = cut_html_string($isia,170,'   ....');
				   }
				   
				   echo $isib;
				   echo '<div style="clear:both"></div> ';
				   ?>               
</div>  

<?php endforeach; ?>   
</div>

<div class="col-sm-4">   
<?php foreach($newsb as $row):?>
<em> <i class="glyphicon glyphicon-object-align-left"></i>&nbsp; <b><?php echo $row->nama_unit;?></b></em>  <br/>
<h6 style="text-transform:uppercase"><?php echo anchor('ekonomi/main/detail_news/'.$row->ID.'/'.url_title($row->JUDUL, 'dash', TRUE).'.html',cut_html_string($row->JUDUL,40,'....'),'data-pjax');?></h6>

                <?php if($row->image){?><img src="<?php echo base_url('assets/image/thumb/'.$row->image);?>" align="left" style="padding-right:4px; width:100px; height:75px"> 
				<?php }else{?>
                <?php }?>
          
           
            <div align="justify">
                   <?php 

				    $isia = $row->ISI_BERITA;
				   
				   if($row->image){
				   $isib = cut_html_string($isia,115,'   ....');
				   }else{
				   
				   $isib = cut_html_string($isia,170,'   ....');
				   }
				   
				   echo $isib;
				   echo '<div style="clear:both"></div> ';
				   ?>               
</div>  
<?php endforeach; ?>     
</div>

<div class="col-sm-4">   
<?php foreach($newsc as $row):?>
<em> <i class="glyphicon glyphicon-object-align-left"></i>&nbsp; <b><?php echo $row->nama_unit;?></b></em>  <br/>
<h6 style="text-transform:uppercase"><?php echo anchor('ekonomi/main/detail_news/'.$row->ID.'/'.url_title($row->JUDUL, 'dash', TRUE).'.html',cut_html_string($row->JUDUL,40,'....'),'data-pjax');?></h6>

                <?php if($row->image){?><img src="<?php echo base_url('assets/image/thumb/'.$row->image);?>" align="left" style="padding-right:4px; width:100px; height:75px"> 
				<?php }else{?>
                <?php }?>
          
           
            <div align="justify">
                   <?php 

				    $isia = $row->ISI_BERITA;
				   
				   if($row->image){
				   $isib = cut_html_string($isia,115,'   ....');
				   }else{
				   
				   $isib = cut_html_string($isia,170,'   ....');
				   }
				   
				   echo $isib;
				   echo '<div style="clear:both"></div> ';
				   ?>               
</div>  
<?php endforeach; ?>     
</div>



</div>
</div>
 

 
</div>
					   </div>

                    </div>

 <!--row-->