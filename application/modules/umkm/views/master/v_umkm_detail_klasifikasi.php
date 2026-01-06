

    
    <div class="row">
        <div class="col-md-12">       
        <div class="panel panel-primary">
  <div class="panel-heading" style="background-color:#D6A431;">DETAIL DATA UMKM</div>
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
      
      <tr>
    <td><a class="btn btn-primary btn-sm" href="<?php echo base_url();?>umkm/admin/umkm_kelembagaan"><i class="glyphicon glyphicon-arrow-left"></i>&nbsp; Back</a></td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
	</table>
			
		</div> <!-- /.box-body -->
	</div>		
    </div>	</div>	
    
   

        
		    <div class="row">
        <div class="col-md-12">       
        <div class="panel panel-primary">
   <div class="panel-heading" style="background-color:#D6A431;">DETAIL DATA KLASIFIKASI UMKM  
   <div class="small pull-right"><a href="<?php echo base_url();?>umkm/admin/form_umkm_klasifikasi/<?= $detail_umkm->ID ?>/0" class="btn btn-primary btn-xs"><i class="glyphicon glyphicon-plus"></i> &nbsp;TAMBAH KLASIFIKASI</a></div>
   </div> 
  <div class="panel-body">
    
		
		<div class="box-body">  
        <div class="row">
         <div class="col-md-12">
        

		
<div id="isi"></div>

</div></div></div></div></div></div>
                    
                    
                    

		</div>	



    






 	
 <script type='text/javascript'>
    $(function(){

    get_klasifikasi_list();   
    
    });    
  
  
  
function get_klasifikasi_list(page){
    var image_load = "<i class='glyphicon glyphicon-refresh'></i>"; 
    $("#isi").html(image_load); 
	var nokec = $('#nokec').val();
	var nm_usaha = $('#nm_usaha').val();
    $.post(site+'umkm/admin/detail_klasifikasi_list/<?= $detail_umkm->ID ?>', {
      limit:$('#limit').val(),
	  nokec: nokec,
	   nm_usaha: nm_usaha,
      page:page
      }, function(data) {
      $("#isi").html(data);     
    }); 
} 
  

</script>
 
 
 
 


 
 
 

 


