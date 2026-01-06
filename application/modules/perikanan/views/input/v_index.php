<div class="row">
        <div class="col-md-12">
        
        <div class="form-group">
  
   <nav class="navbar navbar-default">
  <div class="container-fluid">
  <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
      
      
      <form class="navbar-form navbar-left">
        <div class="form-group">
       <?php  echo form_dropdown('limit',array('25'=>'25','50'=>'50','100'=>'100','1000'=>'1000'),'','id="limit" class=" form-control" onchange="get_input_list()" '); ?> 
          <?php echo form_input('nm_komod','','id="nm_komod" onkeyup="get_input_list()" placeholder="Nama Komoditas"  class="form-control" style=""');?> 
          <?php  echo form_dropdown('kode_prod',$list_master,'','id="kode_prod" style="width:380px" class="form-control" onchange="get_input_list()" '); ?>
           <?php  echo form_dropdown('no_kec',$list_wilayah,'','id="no_kec" class=" form-control" onchange="get_input_list()" '); ?>
           <?php  echo $this->fungsi->build_select_month('bulan','id="bulan" class=" form-control" onchange="get_input_list()"',date('m',strtotime('NOW'))); ?>
            <?php  echo $this->fungsi->build_select_year('tahun','id="tahun" class=" form-control" onchange="get_input_list()"',date('Y',strtotime('NOW'))); ?>
        </div>
       
        
      </form>
    
      </div>
  
 </div><!-- /.container-fluid -->
</nav>
    
      
	

   
    </div>
        
        
          <div class="">
            <div class="box-header with-border">
             <center> <h3 class="box-title">Data Input Perikanan</h3></center>
            </div>          
            <div class="content">
			
			
	
			
			
            <div style="float:right">
	<a href="<?php echo base_url();?>perikanan/admin/import" class="btn btn-success "><i class="glyphicon glyphicon-plus"></i> &nbsp;UPLOAD</a>
    </div><br /><br />
	<div id="isi"></div>
			
			</div></div></div></div>
			
			
			<script type='text/javascript'>
    $(function(){

    get_input_list();   
    
    });    
  
  
  
function get_input_list(page){
    var image_load = "<i class='glyphicon glyphicon-refresh'></i>"; 
    $("#isi").html(image_load); 
	var nm_komod = $('#nm_komod').val();
	var kode_prod = $('#kode_prod').val();
	var no_kec = $('#no_kec').val();
	var bulan = $('#bulan').val();
	var tahun = $('#tahun').val();
    $.post(site+'perikanan/admin/ms_input_list', {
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