<div class="row">
        <div class="col-md-12">
        
        
        <div class="panel panel-primary">
  <div class="panel-heading" style="background-color:#D6A431;">DATA UMKM KELEMBAGAAN</div>
  <div class="panel-body">
   <div class="form-group">
  
   <nav class="navbar navbar-inverse" style="background-color:#D6A431;">
  <div class="container-fluid">
  <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
      
      
      <form class="navbar-form navbar-left">
        <div class="form-group">
        <?php echo form_input('nm_usaha','','id="nm_usaha" onkeyup="get_kelembagaan_list()" placeholder="Nama Usaha"  class="form-control" style=""');?>
		 <?php  echo form_dropdown('nokec',$list_kec,'','id="nokec" class=" form-control" onchange="get_kelembagaan_list()" '); ?> 
        <?php  echo form_dropdown('limit',array('20'=>'20','50'=>'50','100'=>'100','1000'=>'1000'),'','id="limit" class="form-control" onchange="get_kelembagaan_list()" '); ?> 
        </div>
       
       
      </form>
      <div class="navbar-form pull-right">
	   <a href="<?php echo base_url();?>umkm/admin/form_umkm" class="btn btn-primary"><i class="glyphicon glyphicon-plus"></i> &nbsp;TAMBAH</a>
	  </div>
      </div>
  
 </div><!-- /.container-fluid -->
</nav>
    
      
	

   
    </div>
			
	
	<div id="isi"></div>
  </div>
</div>
        
          </div></div>


<script type='text/javascript'>
    $(function(){

    get_kelembagaan_list();   
    
    });    
  
  
  
function get_kelembagaan_list(page){
    var image_load = "<i class='glyphicon glyphicon-refresh'></i>"; 
    $("#isi").html(image_load); 
	var nokec = $('#nokec').val();
	var nm_usaha = $('#nm_usaha').val();
    $.post(site+'umkm/admin/umkm_kelembagaan_list', {
      limit:$('#limit').val(),
	  nokec: nokec,
	   nm_usaha: nm_usaha,
      page:page
      }, function(data) {
      $("#isi").html(data);     
    }); 
} 
  

</script>



  
		

		
	
	

	

	
