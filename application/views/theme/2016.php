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
    
     <script src="<?php echo base_url()?>assets/2016/jQuery/jQuery-2.2.0.min.js"></script>
     <script> var site='<?php echo base_url()?>'; </script>
     
</head>
<body">
    


	
    <div class="container" style="margin-top:20px;">
	
	


	
		<div class="img-responsive" style="width:100%; background:url(<?php echo base_url();?>assets/2016/fardu/img/umkm_header.jpg);  height:150px;
			-moz-border-radius-topleft:10px;
			-webkit-border-top-left-radius:10px;
			border-top-left-radius:10px;
			-moz-border-radius-topright:10px;
			-webkit-border-top-right-radius:10px;
			border-top-right-radius:10px;" >
</div>
<nav class="navbar navbar-default" role="navigation">
</nav>
	
        <div class="row">
		 <div class="col-md-3">
		  <div class="col-md-12">			
              <div class="row text-center">
                    <div class="offer-text">
                        30% Discount
                    </div>
                    <div class="thumbnail product-box">
                        <img src="<?php echo base_url();?>assets/2016/fardu/ItemSlider/images/apokat.jpg" alt="" />
                        <div class="caption">
                            <h3><a href="#">Produk Lokal </a></h3>
                            <p><a href="#"> Banyuwangi </a></p>
                        </div>
                    </div>
                    </div>
               
               <div class="row">
                    <a href="#" class="list-group-item active">Accessaries & Extras
                    </a>
                    <ul class="list-group">
                        <li class="list-group-item">Mobile Accessaries
                             <span class="label label-warning pull-right">456</span>
                        </li>
                        <li class="list-group-item">Men's Accessaries
                             <span class="label label-success pull-right">156</span>
                        </li>
                        <li class="list-group-item">Women's Accessaries
                             <span class="label label-info pull-right">400</span>
                        </li>
                        
                    </ul>
                </div>
               
            </div>
            </div>
            <div class="col-md-9">
			 <?php echo ( isset( $navbar ) ) ? $this->load->view($navbar) : ''; ?>
                
                 <?php echo ( isset( $slide ) ) ? $this->load->view($slide) : ''; ?>
                
				
				
				
				
				
            </div>
            
            <!-- /.col -->
            
         
            <!-- /.col -->
        </div>
		
        <!-- /.row -->
        <div class="row">
            <div class="col-md-3">
                <div>
                   
                    <ul class="list-group">

                        <li class="list-group-item">Mobile
      <span class="label label-primary pull-right">234</span>
                        </li>
                        <li class="list-group-item">Computers
                      <span class="label label-success pull-right">34</span>
                        </li>
                        <li class="list-group-item">Tablets
                         <span class="label label-danger pull-right">4</span>
                        </li>
                        <li class="list-group-item">Appliances
                             <span class="label label-info pull-right">434</span>
                        </li>
                        <li class="list-group-item">Games & Entertainment
                             <span class="label label-success pull-right">34</span>
                        </li>
                    </ul>
                </div>
                <!-- /.div -->
                <div>
                    <a href="#" class="list-group-item active list-group-item-success">Clothing & Wears
                    </a>
                    <ul class="list-group">

                        <li class="list-group-item">Men's Clothing
                             <span class="label label-danger pull-right">300</span>
                        </li>
                        <li class="list-group-item">Women's Clothing
                             <span class="label label-success pull-right">340</span>
                        </li>
                        <li class="list-group-item">Kid's Wear
                             <span class="label label-info pull-right">735</span>
                        </li>

                    </ul>
                </div>
                <!-- /.div -->
                <div>
                    <a href="#" class="list-group-item active">Accessaries & Extras
                    </a>
                    <ul class="list-group">
                        <li class="list-group-item">Mobile Accessaries
                             <span class="label label-warning pull-right">456</span>
                        </li>
                        <li class="list-group-item">Men's Accessaries
                             <span class="label label-success pull-right">156</span>
                        </li>
                        <li class="list-group-item">Women's Accessaries
                             <span class="label label-info pull-right">400</span>
                        </li>
                        <li class="list-group-item">Kid's Accessaries
                             <span class="label label-primary pull-right">89</span>
                        </li>
                        <li class="list-group-item">Home Products
                             <span class="label label-danger pull-right">90</span>
                        </li>
                        <li class="list-group-item">Kitchen Products
                             <span class="label label-warning pull-right">567</span>
                        </li>
                    </ul>
                </div>
                <!-- /.div -->
                <div>
                    <ul class="list-group">
                        <li class="list-group-item list-group-item-success"><a href="#">New Offer's Coming </a></li>
                        <li class="list-group-item list-group-item-info"><a href="#">New Products Added</a></li>
                        <li class="list-group-item list-group-item-warning"><a href="#">Ending Soon Offers</a></li>
                        <li class="list-group-item list-group-item-danger"><a href="#">Just Ended Offers</a></li>
                    </ul>
                </div>
                <!-- /.div -->
               
                <!-- /.div -->
            </div>
            <!-- /.col -->
            <div class="col-md-9">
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
        <!-- /.row -->
        
         <div class="row">
        <div class="col-md-3">
        
        </div>
         <div class="col-md-9">
        <?php echo ( isset( $news_kab ) ) ? $this->load->view($news_kab) : ''; ?>
        </div>
    </div>
        
        
    </div>
    
   
   
    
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
          <a class="btn btn-success  btn-mn" href="<?php echo base_url('auth/logout')?>"><i class="glyphicon glyphicon-user glyphicon-white"></i>&nbsp; Logout</a>
          <?php }?> 
          </div>  
    </div>
    </div>
    
     
    <!-- /.col -->
    <!--Footer end -->
    <!--Core JavaScript file  -->
    <script src="<?php echo base_url();?>assets/2016/fardu/js/jquery-1.10.2.js"></script>
    <!--bootstrap JavaScript file  -->
    <script src="<?php echo base_url();?>assets/2016/fardu/js/bootstrap.js"></script>
    <!--Slider JavaScript file  -->
    <script src="<?php echo base_url();?>assets/2016/fardu/ItemSlider/js/modernizr.custom.63321.js"></script>
    <script src="<?php echo base_url();?>assets/2016/fardu/ItemSlider/js/jquery.catslider.js"></script>
    
    
  
    

    
    <script>
        $(function () {

            $('#mi-slider').catslider();

        });
		</script>
</body>
</html>
