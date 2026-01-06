
        <div class="panel panel-default">
  <div class="panel-heading">DATA UMKM KABUPATEN BANYUWANGI</div>
  <div class="panel-body">
   <div class="form-group">
  
   <nav class="navbar navbar-default">
  <div class="container-fluid">
  <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
      
      
      <form class="navbar-form navbar-left">
        <div class="form-group">
         <?php echo form_input('nama','','id="nama" onkeyup="get_umkm_list()" placeholder="Nama Usaha"  class="form-control" style=""');?> 
       
        <?php  echo form_dropdown('limit',array('20'=>'20','50'=>'50','100'=>'100','1000'=>'1000'),'','id="limit" class="form-control" onchange="get_umkm_list()" '); ?> 
        </div>
       
       
      </form>
      
      </div>
  
 </div><!-- /.container-fluid -->
</nav>
    
      
	

   
    </div>
			
	
	<div id="isi"></div>
  </div>
</div>
        
        
        


<script type='text/javascript'>
    $(function(){

    get_umkm_list();   
    
    });    
  
  
  
function get_umkm_list(page){
    var image_load = "<i class='glyphicon glyphicon-refresh'></i>"; 
    $("#isi").html(image_load); 
	var nama = $('#nama').val();
    $.post(site+'home/main/umkm_list', {
      limit:$('#limit').val(),
	    nama: nama,
      page:page
      }, function(data) {
      $("#isi").html(data);     
    }); 
} 
  

</script>



  
		

	
	
	
	

	

	
