
  <div class="row">
  <div class="col-md-12">
  <div class="panel panel-default">
   <div class="panel panel-heading">Statistik Komoditas Pertanian</div>
   <div class="panel-body">
   
   <div class="form-group">
  
   <nav class="navbar navbar-default">
  <div class="container-fluid">
  <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1"> 
      
      <form class="navbar-form navbar-left">
        <div class="form-group">
    
         
         
            <?php  echo form_dropdown('no_kec',$list_wilayah,'','id="no_kec" class=" form-control" onchange="get_input_list()" '); ?>
         
        </div>   
        
      </form>    
      </div>  
 </div>
</nav>
    </div>
   
   
	<div id="isi"></div>
   
   </div>  
  </div>
  </div></div>
  
 
	
	
  
  



            
            
            
            
			
			
			<script type='text/javascript'>
    $(function(){

    get_input_list();   
    
    });    
  
  
  
function get_input_list(page){
    var image_load = "<i class='fa fa-refresh fa-spin'></i>"; 
    $("#isi").html(image_load); 
	var nm_komod = $('#nm_komod').val();
	var kode_prod = $('#kode_prod').val();
	var no_kec = $('#no_kec').val();
	var bulan = $('#bulan').val();
	var tahun = $('#tahun').val();
    $.post(site+'pertanian/admin/grafik_list', {
      limit:$('#limit').val(),
	   nm_komod: nm_komod,
	  kode_prod: kode_prod,
	  no_kec: no_kec,
	   bulan: bulan,
	    tahun: tahun,
      page:page
      }, function(data) {
      $("#isi").html(data);     
    }); 
} 
  

</script>