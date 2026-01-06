

<link rel="stylesheet" href="//blueimp.github.io/Gallery/css/blueimp-gallery.min.css">
<link rel="stylesheet" href="<?php echo base_url()?>assets/Image-Gallery/css/bootstrap-image-gallery.css">

	<script type="text/javascript">
		function updateDatabase(newLat, newLng)
		{
			// make an ajax request to a PHP file
			// on our site that will update the database
			// pass in our lat/lng as parameters
			$.post(
				"/my_controller/update_coords", 
				{ 'newLat': newLat, 'newLng': newLng, 'var1': 'value1' }
			)
			.done(function(data) {
				alert("Database updated");
			});
		}
	</script>
    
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
  <div class="panel-heading" style="background-color:#D6A431;">FOTO DATA PRODUKSI UMKM <div class="small pull-right">*) Silahkan Upload Foto Produk Usaha</div></div> 
  <div class="panel-body">
    
		
		<div class="box-body">  
        <div class="row">
         <div class="col-md-12">
        <div class="col-md-6">
        <?php echo form_open_multipart('umkm/admin/form_foto_produksi/'.$detail_umkm->ID, 'class="form-horizontal"');?> 
					<div class="form-group">
						<div class="col-md-6">
							<input id="input-id" name="file" type="file" class="file" >
						</div>
					</div> 
					<div class="form-group">
						<div class="col-md-4">
							<?php echo form_submit('submit', 'Upload','class="btn btn-success "');?>        
						</div>
					</div>
					</form>
        
        </div>

		<div class="col-md-6">
                     <div class="col-md-12">
                     <?php foreach($foto as $fot):?>
                     <div class="col-md-4">   
                     
								<a href="<?php echo base_url()?>assets/2016/gallery/resize/<?= $fot->foto ?>" id="#blueimp-gallery" title="Foto" data-gallery>
									<img class="img-responsive img-thumbnail" style="width:150px; height:150px;" src="<?php echo base_url();?>assets/2016/gallery/resize/<?= $fot->foto ?>" />
								</a>
                                <div class="caption">
									<p><a href="<?php echo base_url()?>umkm/admin/delfoto_produksi/<?php echo $fot->KD_LEMBAGA?>/<?php echo $fot->ID?>" class="btn btn-danger btn-xs pull-right" role="button"><i class="glyphicon glyphicon-trash"></i>&nbsp; Hapus</a></p>
								</div>
                                
                                </div>
                                
                                   
                    
                     <?php endforeach?>
                     </div>
                     </div>

</div></div></div></div></div></div>
                    
                    
                    

		</div>

        
		    <div class="row">
        <div class="col-md-12">       
        <div class="panel panel-primary">
   <div class="panel-heading" style="background-color:#D6A431;">DETAIL DATA PRODUKSI UMKM  
   <div class="small pull-right"><a href="<?php echo base_url();?>umkm/admin/form_umkm_produksi/<?= $detail_umkm->ID ?>/0" class="btn btn-primary btn-xs"><i class="glyphicon glyphicon-plus"></i> &nbsp;TAMBAH PRODUKSI</a></div>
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

    get_produksi_list();   
    
    });    
  
  
  
function get_produksi_list(page){
    var image_load = "<i class='glyphicon glyphicon-refresh'></i>"; 
    $("#isi").html(image_load); 
	var nokec = $('#nokec').val();
	var nm_usaha = $('#nm_usaha').val();
    $.post(site+'umkm/admin/detail_produksi_list/<?= $detail_umkm->ID ?>', {
      limit:$('#limit').val(),
	  nokec: nokec,
	   nm_usaha: nm_usaha,
      page:page
      }, function(data) {
      $("#isi").html(data);     
    }); 
} 
  

</script>


<!-- The Bootstrap Image Gallery lightbox, should be a child element of the document body -->
<div id="blueimp-gallery" class="blueimp-gallery">
    <!-- The container for the modal slides -->
    <div class="slides"></div>
    <!-- Controls for the borderless lightbox -->
    <h3 class="title"></h3>
    <a class="prev">‹</a>
    <a class="next">›</a>
    <a class="close">×</a>
    <a class="play-pause"></a>
    <ol class="indicator"></ol>
    <!-- The modal dialog, which will be used to wrap the lightbox content -->
    <div class="modal fade">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" aria-hidden="true">&times;</button>
                    <h4 class="modal-title"></h4>
                </div>
                <div class="modal-body next"></div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left prev">
                        <i class="glyphicon glyphicon-chevron-left"></i>
                        Previous
                    </button>
                    <button type="button" class="btn btn-primary next">
                        Next
                        <i class="glyphicon glyphicon-chevron-right"></i>
                    </button>
                </div>
				
            </div>
        </div>
    </div>
</div>
 
 
 
 
 

 
<script src="//blueimp.github.io/Gallery/js/jquery.blueimp-gallery.min.js"></script> 
 <script src="<?php echo base_url()?>assets/Image-Gallery/js/bootstrap-image-gallery.min.js"></script>
 
<script type="text/javascript">
$('input[id=lefile]').change(function() {
$('#photoCover').val($(this).val());
});
</script>