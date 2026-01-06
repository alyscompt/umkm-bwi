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
                <a class="navbar-brand" href="<?php echo base_url();?>"><strong>HOME</strong></a>
            </div>

            <!-- Collect the nav links, forms, and other content for toggling -->
            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">


                <ul class="nav navbar-nav navbar-left">
                     <li><a href="#">DATA UMKM</a></li>
                    <li><a href="#">GALLERY</a></li>
                    <li><a href="#">CONTACT</a></li>

                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">PRODUK KHAS BANYUWANGI &nbsp; <b class="caret"></b></a>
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
    <a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="glyphicon glyphicon-align-justify glyphicon-white"></i>&nbsp; Users <b class="caret"></b></a>
    <ul class="dropdown-menu">
        <li><a href="<?php echo base_url('auth/create_user')?>">Tambah User</a></li>
        <li><a href="<?php echo base_url('auth/')?>">Setup User</a></li>
         <li class="divider"></li>
        <li><a href="<?php echo base_url('auth/change_password')?>"><i class="icon-th-large "></i> Ubah Password</a></li>
         <li class="divider"></li>
        <li><a href="<?php echo base_url('auth/logout')?>">Logout</a></li>
    </ul>
</li>

            
        <?php }?>   
                </ul>
                
            </div>
            <!-- /.navbar-collapse -->
        </div>
        <!-- /.container-fluid -->
    </nav>