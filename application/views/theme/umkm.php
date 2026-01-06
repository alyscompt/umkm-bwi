<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
    <title><?php echo $title; ?></title>
    <!-- Bootstrap core CSS -->
    <link href="<?php echo base_url();?>assets/2016/fardu/css/bootstrap.css" rel="stylesheet">
    <!-- Fontawesome core CSS -->
    <link href="<?php echo base_url();?>assets/2016/fardu/css/font-awesome.min.css" rel="stylesheet" />
    <!--GOOGLE FONT -->
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css'>
    <!--Slide Show Css -->
    <link href="<?php echo base_url();?>assets/2016/fardu/ItemSlider/css/main-style.css" rel="stylesheet" />
    <!-- custom CSS here -->
    <link href="<?php echo base_url();?>assets/2016/fardu/css/style.css" rel="stylesheet" />
        
         <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    
    <!-- ApexCharts CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts@3.41.0/dist/apexcharts.css">
        <link rel="stylesheet" href="<?php echo base_url('assets/dashboard/css/dashboard.css'); ?>">

     <script src="<?php echo base_url()?>assets/2016/jQuery/jQuery-2.2.0.min.js"></script>
     <script> var site='<?php echo base_url()?>'; </script>
</head>
<body">
    


	
    <div class="container" style="margin-top:20px;">
	
	


	
		<!--<div class="img-responsive" style="width:100%; background:url(< //?php echo base_url();?>assets/2016/fardu/img/umkm_header.jpg);  height:150px;
			-moz-border-radius-topleft:10px;
			-webkit-border-top-left-radius:10px;
			border-top-left-radius:10px;
			-moz-border-radius-topright:10px;
			-webkit-border-top-right-radius:10px;
			border-top-right-radius:10px;" >
</div>-->
<nav class="navbar navbar-default" role="navigation" style="background-color:#D6A431;">
<div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="<?php echo base_url();?>"><strong>UMKM BANYUWANGI</strong></a>
            </div>
</nav>
	
        <div class="row">
		 
            <div class="col-md-12">
			<!-- < //?php echo ( isset( $nav_admin ) ) ? $this->load->view($nav_admin) : ''; ?>-->
                
                
                
			 <?php echo ( isset( $nav_admin_content ) ) ? $this->load->view($nav_admin_content) : ''; ?>		
				
				
				
				
            </div>
            
            <!-- /.col -->
            
         
            <!-- /.col -->
        </div>
		
        <!-- /.row -->
        <div class="row">
            
            <!-- /.col -->
            <div class="col-md-12">
            <?php	
				if($this->session->flashdata('message'))
				{
					$message	= $this->session->flashdata('message');
				}
				?>
				<?php if (!empty($message)): ?>
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						<?php echo $message; ?>
					</div>
				<?php endif; ?>
                
                <?php echo ( isset( $content ) ) ? $this->load->view($content) : ''; ?>
                
            </div>
            <!-- /.col -->
        </div>
        
        
         
        
        
    </div>
    
   <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="detailModalLabel">
                    <i class="fas fa-info-circle"></i> Detail UMKM
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="detailModalBody">
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Memuat data...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>

   <!--  <div class="modal fade"  id="ajax-modal"  tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">

<div id="ajax-modalin"></div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div> -->
    
    <!-- /.container -->
  

    <!--Footer -->
  
    <!-- /.col -->
	<div class="container">
    <div class="col-md-12 end-box ">
        &copy; <?php echo date('Y',strtotime('NOW')) ?> | &nbsp; All Rights Reserved | &nbsp; www.umkm.banyuwangikab.go.id | &nbsp; Kabupaten Banyuwangi
       <div class="pull-right">
        <?php if (!$this->ion_auth->logged_in())
		{?>         
        <a class="btn btn-success  btn-mn" href="<?php echo base_url()?>auth/login"><i class="glyphicon glyphicon-user glyphicon-white"></i>&nbsp; Login</a>
          <?php }else{?>
          <a class="btn btn-success  btn-mn" href="<?php echo base_url('auth/logout')?>"><i class="glyphicon glyphicon-user glyphicon-white"></i>&nbsp;  Logout</a>
          <?php }?> 
          </div>  
    </div>
    </div>
    <!-- /.col -->
    <!--Footer end -->
    <!--Core JavaScript file  -->

     <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    
    <!-- ApexCharts JS -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.41.0/dist/apexcharts.min.js"></script>
    
    <!-- Base URL for JavaScript -->
    <script>
        var base_url = '<?php echo base_url(); ?>';
    </script>
    
    <!-- Error Handler (load first) -->
    <script src="<?php echo base_url('assets/dashboard/js/error-handler.js'); ?>"></script>
    
    <!-- Custom JS -->
    <script src="<?php echo base_url('assets/dashboard/js/datatables-config.js'); ?>"></script>
    <script src="<?php echo base_url('assets/dashboard/js/dash_dashboard.js'); ?>"></script>

    <!-- <script src="<?php echo base_url();?>assets/2016/fardu/js/jquery-1.10.2.js"></script> -->
    <!--bootstrap JavaScript file  -->
    <script src="<?php echo base_url();?>assets/2016/fardu/js/bootstrap.js"></script>
    <!--Slider JavaScript file  -->
    <script src="<?php echo base_url();?>assets/2016/fardu/ItemSlider/js/modernizr.custom.63321.js"></script>
    <script src="<?php echo base_url();?>assets/2016/fardu/ItemSlider/js/jquery.catslider.js"></script>
    
    
    <script src="<?php echo base_url();?>assets/2016/js/app.js"></script></script>
    
    <script>
        $(function () {

            $('#mi-slider').catslider();

        });
		</script>
</body>
</html>
