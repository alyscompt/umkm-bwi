


<div class="row">
        <div class="col-md-12">       
        <div class="panel panel-primary">
  <div class="panel-heading">DATA UMKM</div>
  <div class="panel-body">
  
   <table width="100%" border="0" cellspacing="0" cellpadding="0">
	  
	  <tr>
		<td width="150">NAMA USAHA</td>
		<td width="20">:</td>
		<td><?php echo $detail_umkm->NAMA_USAHA?></td>
	  </tr>
	  
	  <tr>
		<td>NAMA PEMILIK</td>
		<td>:</td>
		<td><?php echo $detail_umkm->NAMA_PEMILIK?></td>
	  </tr>  
	 
	  
	
	    <tr>
		<td>Alamat</td>
		<td>:</td>
		<td><?php echo $detail_umkm->ALAMAT ?> ( <?php echo $detail_umkm->NO_TELP ?> )</td>
	  </tr>
	
	     
       <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
      <?php	  	
		$mapnya = $this->db->query('SELECT * FROM umkm_kelembagaan_detail_map where KD_LEMBAGA = "'.$detail_umkm->ID.'"')->row();	
	  ?>
      
	</table>
  
  </div> </div> </div>  </div>


<div class="row">
        <div class="col-md-12">       
        <div class="panel panel-primary">
  <div class="panel-heading">FOTO UMKM</div>
  <div class="panel-body">
  <div class="row">
	
			
			
						
                     <div class="col-md-12"  id="links">
                     <?php foreach($foto as $fot):?>
                     <div class="col-md-6">          
								<img class="img-responsive img-thumbnail" src="<?php echo base_url();?>assets/2016/gallery/resize/<?= $fot->foto ?>" />		
                               </div>
                                
                                   
                    
                     <?php endforeach?>
                     </div>
                    
				
		
			</div>
  
  </div>  </div>  </div>  </div>  





 
 
 
 
 



