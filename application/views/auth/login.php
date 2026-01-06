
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
</head>

    


	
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
		 
            <div class="col-md-12">
			<!---- NAVABAR ADMIN -->
                
            
            <nav class="navbar navbar-default" role="navigation">
        <div class="">
            <!-- Brand and toggle get grouped for better mobile display -->
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="<?php echo base_url();?>"><strong>UMKM</strong></a>
            </div>

            <!-- Collect the nav links, forms, and other content for toggling -->
            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">


                <ul class="nav navbar-nav navbar-left">
                    <li><a href="#">Data UMKM</a></li>
                    <li><a href="#">Gallery</a></li>
                    <li><a href="#">Contact</a></li>

                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">Produk Khas Banyuwangi <b class="caret"></b></a>
                        <ul class="dropdown-menu">
						 <li class="divider"></li>
                            <li><a href="#"><i class="glyphicon glyphicon-chevron-right"></i>&nbsp; Makanan</a></li>
                            <li><a href="#"><i class="glyphicon glyphicon-chevron-right"></i>&nbsp; Buah Lokal</a></li>
                             <li><a href="#"><i class="glyphicon glyphicon-chevron-right"></i>&nbsp; Kerajinan</a></li>
                            <li class="divider"></li>
                           
                        </ul>
                    </li>
                </ul>
                
                <ul class="nav navbar-nav navbar-right">
                     <?php if (!$this->ion_auth->logged_in())
		{?>         
            <li><a class="btn btn-success" href="<?php echo base_url()?>auth/login"><i class="glyphicon glyphicon-user glyphicon-white"></i>&nbsp; Login</a></li>	
        <?php }else{?>
		<li>
					<table>
						<tr>
							<td align="right" valign="top">
							<font color="#FFFFFF">
								<b style="text-transform:capitalize;"><?php echo $this->siup->nama_jabstr() ;?> </b> | <?php echo $this->siup->nama_team() ;?> &nbsp;<br />
								<i><?php echo $this->siup->company_user() ;?></i> &nbsp; 
							</font>
							</td>
							<td>
								<table bordercolor="white" border="1"><tr><td>
								<span align="center">
									<img src="<?php echo base_url();?>assets/2016/image/home-user-icon.png" width=33 />
								</span>
								</td></tr></table>
							</td>
						</tr>
					</table>
				</li>
		
                <li class="dropdown">
<a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="glyphicon glyphicon-align-justify glyphicon-white"></i> Profil <b class="caret"></b></a>
<ul class="dropdown-menu">
  <li><a href="<?php echo base_url('auth/change_password')?>"><i class="icon-th-large "></i> Ubah Password</a></li>
</ul>
</li>       
        
		<li class="dropdown">
    <a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="icon-align-justify  icon-white"></i> Users <b class="caret"></b></a>
    <ul class="dropdown-menu">
        <li><a href="<?php echo base_url('auth/create_user')?>">Add User</a></li>
        <li><a href="<?php echo base_url('auth/')?>">Manage user</a></li>
        <li><a href="<?php echo base_url('auth/logout')?>">Logout</a></li>
    </ul>
</li>

<li><a href="<?php echo base_url('auth/change_password')?>"><i class="icon-th-large  icon-white"></i> Settings</a></li>
            
        <?php }?>   
                </ul>
                
            </div>
            <!-- /.navbar-collapse -->
        </div>
        <!-- /.container-fluid -->
    </nav>
                
				
			<!-- NAVBAR ADMIN END --->
				
				
				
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

 
  
   <div class="panel panel-success">
      <div class="panel panel-heading">LOGIN</div>
	<div class="panel-body">
	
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
  
        <form action="<?php echo base_url('auth/login')?>" method="post" accept-charset="utf-8">
            
			<table width="50%">
			<tr>
			<td></td>
			<td></td>
			<td>
			
			<div class="clearfix">
                <div class="input-prepend">
                <span class="add-on"><i class="icon-envelope"></i></span>
              
                <input class="form-control" type="text" name="identity" value="" id="identity" autocomplete="off" placeholder="Usernames">
                </div>
              </div>
			</td>
			</tr>
            
			<tr>
			<td><hr/></td>
			<td><hr/></td>
			<td><hr/></td>
			</tr>
			<tr>
			<td></td>
			<td></td>
			<td>
			<div class="clearfix">
                <div class="input-prepend">
                <span class="add-on"><i class="icon-lock"></i></span>
                <input type="password" class="form-control form-control-user" id="password" placeholder="Password">
                </div>
              </div>
			</td>
			</tr>
			<tr>
			<td><hr/></td>
			<td><hr/></td>
			<td><hr/></td>
			</tr>
			<tr>
			<td></td>
			<td></td>
			<td></td>
			</tr>
			<tr>
			<td></td>
			<td></td>
			<td>
			<button class="btn btn-primary pull-right" type="submit"><i class="glyphicon glyphicon-lock icon-white"></i>&nbsp; Login</button>
			</td>
			</tr>
			</table>
			
			
              
              

            
          </form>
	</div>
	</div>
	
	
    
    
    
     </div>
            <!-- /.col -->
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
          <a class="btn btn-success  btn-mn" href="<?php echo base_url('auth/logout')?>"><i class="glyphicon glyphicon-user glyphicon-white"></i>&nbsp;  Logout</a>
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

