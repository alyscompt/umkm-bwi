<div class="row">
        <div class="col-md-12">
        
        
        <div class="panel panel-default">
  <div class="panel-heading">Master Data Komuditas</div>
  <div class="panel-body">
   <div class="form-group">
  
   <nav class="navbar navbar-default">
  <div class="container-fluid">
  <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
      
      
      <form class="navbar-form navbar-left">
        <div class="form-group">
        <?php echo form_input('ket_nama','','id="ket_nama" onkeyup="get_ms_sub_list()" placeholder="Nama Komoditas"  class="form-control" style=""');?> 
        <?php  echo form_dropdown('limit',array('20'=>'20','50'=>'50','100'=>'100','1000'=>'1000'),'','id="limit" class="form-control" onchange="get_ms_sub_list()" '); ?> 
        </div>
       
        <a href="<?php echo base_url();?>pertanian/admin/form_komoditas" class="btn btn-success"><i class="glyphicon glyphicon-plus"></i> &nbsp;TAMBAH</a>
      </form>
      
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

    get_ms_sub_list();   
    
    });    
  
  
  
function get_ms_sub_list(page){
    var image_load = "<i class='glyphicon glyphicon-refresh'></i>"; 
    $("#isi").html(image_load); 
	var ket_nama = $('#ket_nama').val();
    $.post(site+'pertanian/admin/komoditas_list', {
      limit:$('#limit').val(),
	  ket_nama: ket_nama,
      page:page
      }, function(data) {
      $("#isi").html(data);     
    }); 
} 
  

</script>



  
		
<div class="modal modal-wide fade"  id="ajax-modal"  tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
<div id="ajax-modal"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
		
		<script>
        $(function(){
            $(document).on('click','.form-modal',function(e){
                e.preventDefault();
                $("#ajax-modal").modal('show');
                $.post('<?php echo base_url();?>pertanian/admin/form_komoditas',
                    {id:$(this).attr('data-id')},
                    function(html){
                        $(".modal-body").html(html);
                    }   
                );
            });
        });
	</script>
	
	
	

	

	
