<!--
Author: W3layouts
Author URL: http://w3layouts.com
License: Creative Commons Attribution 3.0 Unported
License URL: http://creativecommons.org/licenses/by/3.0/
-->
<!DOCTYPE html>
<html>
<head>
<title><?php echo $title; ?></title>
<!-- for-mobile-apps -->
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="Smart Shop Responsive web template, Bootstrap Web Templates, Flat Web Templates, Android Compatible web template, 
Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyEricsson, Motorola web design" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false);
		function hideURLbar(){ window.scrollTo(0,1); } 
        </script>
<!-- //for-mobile-apps -->
<link href="<?php echo base_url();?>assets/2017/css/bootstrap.css" rel="stylesheet" type="text/css" media="all" />
<!-- pignose css -->
<link href="<?php echo base_url();?>assets/2017/css/pignose.layerslider.css" rel="stylesheet" type="text/css" media="all" />


<!-- //pignose css -->
<link href="<?php echo base_url();?>assets/2017/css/style.css" rel="stylesheet" type="text/css" media="all" />
<link href="<?php echo base_url();?>assets/2017/css/slider.css" rel="stylesheet" type="text/css" media="all" />
<!-- js -->
<script type="text/javascript" src="<?php echo base_url();?>assets/2017/js/jquery-2.1.4.min.js"></script>
<!-- //js -->
<!-- cart -->
	<script src="<?php echo base_url();?>assets/2017/js/simpleCart.min.js"></script>

<!-- cart -->
<!-- for bootstrap working -->
	<script type="text/javascript" src="<?php echo base_url();?>assets/2017/js/bootstrap-3.1.1.min.js"></script>
<!-- //for bootstrap working -->
<link href='//fonts.googleapis.com/css?family=Montserrat:400,700' rel='stylesheet' type='text/css'>
<link href='//fonts.googleapis.com/css?family=Lato:400,100,100italic,300,300italic,400italic,700,900,900italic,700italic' rel='stylesheet' type='text/css'>
<script src="<?php echo base_url();?>assets/2017/js/jquery.easing.min.js"></script>
 <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" media="all">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css" rel="stylesheet" media="all">
        <script src="<?php echo base_url()?>assets/2016/jQuery/jQuery-2.2.0.min.js"></script>
     <script> var site='<?php echo base_url()?>'; </script>
</head>
<body>
<!-- header -->

<!-- //header -->
<!-- header-bot -->
<div class="header-bot" style="background-color:#ffa210;">
	<div class="container">
		<div class="col-md-3 header-left">
			<h1><a href="<?php echo base_url();?>"><img src="<?php echo base_url();?>assets/2017/images/bwiumkm_header.png"></a></h1>
		</div>
		<div class="col-md-6 header-middle">
			<form>
				<div class="search">
					<input type="search" value="Pencarian" onFocus="this.value = '';" onBlur="if (this.value == '') {this.value = 'Pencarian';}" required>
				</div>
				
				<div class="sear-sub">
					<input type="submit" value=" ">
				</div>
				<div class="clearfix"></div>
			</form>
		</div>
		<div class="col-md-3 header-right footer-bottom">
			<ul>				
				</li>
				<li><a class="fb" href="#"></a></li>
				<li><a class="twi" href="#"></a></li>
				<li><a class="insta" href="#"></a></li>
				<li><a class="you" href="#"></a></li>
			</ul>
		</div>
		<div class="clearfix"></div>
	</div>
</div>
<!-- //header-bot -->
<!-- banner -->
<?php echo ( isset( $navbar ) ) ? $this->load->view($navbar) : ''; ?>

 <?php echo ( isset( $slide ) ) ? $this->load->view($slide) : ''; ?>

<br /><br />
<div class="content-bottom">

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
              
                <input class="form-control" type="text" name="identity" value="" id="identity" autocomplete="off" placeholder="Username">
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
                <input type="password" class="form-control" name="password" placeholder="Password">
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

<div class="product-easy">
	<div class="container">
		
		<script src="<?php echo base_url();?>assets/2017/js/easyResponsiveTabs.js" type="text/javascript"></script>
		<script type="text/javascript">
							$(document).ready(function () {
								$('#horizontalTab').easyResponsiveTabs({
									type: 'default', //Types: default, vertical, accordion           
									width: 'auto', //auto or any width like 600px
									fit: true   // 100% fit in a container
								});
							});
							
		</script>
		
	</div>
</div>
<!-- //product-nav -->

<div class="coupons" style="background-color:#352b29">
	<div class="container" >
		<div class="coupons-grids text-center">
			<div class="col-md-3 coupons-gd">
				<h3>Buy your product in a simple way</h3>
			</div>
			<div class="col-md-3 coupons-gd">
				<span class="glyphicon glyphicon-user" aria-hidden="true"></span>
				<h4>LOGIN TO YOUR ACCOUNT</h4>
				<p>Login User with your Account</p>
			</div>
			<div class="col-md-3 coupons-gd">
				<span class="glyphicon glyphicon-ok" aria-hidden="true"></span>
				<h4>SELECT YOUR ITEM</h4>
				<p>Select your item with your Account</p>
			</div>
			<div class="col-md-3 coupons-gd">
				<span class="glyphicon glyphicon-credit-card" aria-hidden="true"></span>
				<h4>MAKE PAYMENT</h4>
				<p>Make Payment with your Account</p>
			</div>
			<div class="clearfix"> </div>
		</div>
	</div>
</div>
<!-- footer -->
<div class="footer">
	<div class="container">
    
   
		<div class="clearfix"></div>
		<p class="copy-right">&copy <?php echo date('Y',strtotime('NOW'));?> Umkm Banyuwangi |  <a href="http://banyuwangikab.go.id/" target="_blank">Pemerintah Kabupaten Banyuwangi</a></p>
	</div>
</div>
<!-- //footer -->
<!-- login -->
			<div class="modal fade" id="myModal4" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
				<div class="modal-dialog" role="document">
					<div class="modal-content modal-info">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>						
						</div>
						<div class="modal-body modal-spa">
							<div class="login-grids">
								<div class="login">
									<div class="login-bottom">
										<h3>Sign up for free</h3>
										<form>
											<div class="sign-up">
												<h4>Email :</h4>
												<input type="text" value="Type here" onFocus="this.value = '';" onBlur="if (this.value == '') {this.value = 'Type here';}" required>	
											</div>
											<div class="sign-up">
												<h4>Password :</h4>
												<input type="password" value="Password" onFocus="this.value = '';" onBlur="if (this.value == '') {this.value = 'Password';}" required>
												
											</div>
											<div class="sign-up">
												<h4>Re-type Password :</h4>
												<input type="password" value="Password" onFocus="this.value = '';" onBlur="if (this.value == '') {this.value = 'Password';}" required>
												
											</div>
											<div class="sign-up">
												<input type="submit" value="REGISTER NOW" >
											</div>
											
										</form>
									</div>
									<div class="login-right">
										<h3>Sign in with your account</h3>
										<form>
											<div class="sign-in">
												<h4>Email :</h4>
												<input type="text" value="Type here" onFocus="this.value = '';" onBlur="if (this.value == '') {this.value = 'Type here';}" required>	
											</div>
											<div class="sign-in">
												<h4>Password :</h4>
												<input type="password" value="Password" onFocus="this.value = '';" onBlur="if (this.value == '') {this.value = 'Password';}" required>
												<a href="#">Forgot password?</a>
											</div>
											<div class="single-bottom">
												<input type="checkbox"  id="brand" value="">
												<label for="brand"><span></span>Remember Me.</label>
											</div>
											<div class="sign-in">
												<input type="submit" value="SIGNIN" >
											</div>
										</form>
									</div>
									<div class="clearfix"></div>
								</div>
								<p>By logging in you agree to our <a href="#">Terms and Conditions</a> and <a href="#">Privacy Policy</a></p>
							</div>
						</div>
					</div>
				</div>
			</div>
<!-- //login -->

	<script src="<?php echo base_url();?>assets/2017/js/slider.js"></script>
    
</body>
</html>
