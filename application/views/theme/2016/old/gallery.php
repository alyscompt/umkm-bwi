<link rel="stylesheet" href="//blueimp.github.io/Gallery/css/blueimp-gallery.min.css">
<link rel="stylesheet" href="<?php echo base_url()?>assets/Image-Gallery/css/bootstrap-image-gallery.css">

<div class="panel panel-info ">
                        <div class="panel-heading">
                          <i class="glyphicon glyphicon-list-alt"></i>&nbsp; Gallery Kegiatan
                        </div>
                        <div class="panel-body ">
						
                       

<div class="list-group">
 <?php $kode = ''; foreach($gallerylist as $row_foto): $kode = $row_foto->KODE_GAL;?> 
 		<?php $detail = $this->db->query("SELECT * FROM gallery_detail WHERE ID_GAL = '".$kode."' AND active = '1'")->result(); ?>   
 <a href="<?php echo base_url()?>assets/gallery/resize/<?= $row_foto->foto ?>" id="#blueimp-gallery" title="Foto" data-gallery class="list-group-item">  
   <span class="badge"><?= $row_foto->jum_foto ?></span>
   <?= $row_foto->JUDUL ?>
  </a>
  <?php endforeach ?>
</div>
                        
                        
                        
                        
                        </div>
                        
						<div align="right" style="margin-top:-5px;">
				<a class="btn btn-info btn-sm" href="<?php echo base_url();?>ekonomi/main/gallery"><i class="glyphicon glyphicon-folder-open"></i>&nbsp;&nbsp; Selengkapnya</a>
						</div>
						</div>
						
						
						
            <div class="panel panel-info ">
                        <div class="panel-heading">
                          <i class="glyphicon glyphicon-list-alt"></i>&nbsp; Inflasi Bulanan Sep 2016 8 Kota Jawa Timur
                        </div>
                        <div class="panel-body ">
                        
                        <center>
                         <a class="img-responsive" href="<?php echo base_url()?>assets/2016/image/ihk_month_2_month.jpg" id="#blueimp-gallery" title="Foto" data-gallery>
                        <img style="width:100%" src="<?php echo base_url();?>assets/2016/image/ihk_month_2_month.jpg" class="img-responsive" />
                        </a>
                        </center>
                        </div></div>
           
            
           
             <div class="panel panel-info ">
                        <div class="panel-heading">
                          <i class="glyphicon glyphicon-list-alt"></i>&nbsp; Inflasi Tahunan Sep 2016 8 Kota Jawa Timur
                        </div>
                        <div class="panel-body ">
                        
                        <center>
                         <a class="img-responsive" href="<?php echo base_url()?>assets/2016/image/ihk_year_2_year.jpg" id="#blueimp-gallery" title="Foto" data-gallery>
                        <img style="width:100%" src="<?php echo base_url();?>assets/2016/image/ihk_year_2_year.jpg" class="img-responsive" />
                         </a>
                        </center>
                        
                        </div></div>
                        
              
                     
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
                <div class="modal-body next">
              
                </div>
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