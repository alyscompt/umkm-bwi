<nav class="navbar navbar-default" role="navigation" style="background-color:#D6A431;">
     
	  <div class="content">
        <div class="navbar-header">
          <a href="<?php echo base_url();?>" class="navbar-brand">Admin Panel</a>
          <button class="navbar-toggle" type="button" data-toggle="collapse" data-target="#navbar-main">
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
        </div>
        <div class="navbar-collapse collapse" id="navbar-main">
          <ul class="nav navbar-nav">
		     
            
          <!--   <li  class="<?php if(isset($menu)){echo ismenu($menu,'d_master');}?> dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" id="themes"><i class="glyphicon glyphicon-object-align-left"></i>&nbsp; Data Master &nbsp;<span class="caret"></span></a>
                        <ul class="dropdown-menu">
                        <li class="divider"></li>
                         <li class="<?php if(isset($sub_menu)){echo ismenu($sub_menu,'umkm_lembaga');}?>">
                <?php echo anchor('umkm/admin/umkm_kelembagaan', '<i class="glyphicon glyphicon-chevron-right"></i>&nbsp;   UMKM Kelembagaan','data-pjax'); ?>
 				</li>
                          
                        
				                       
                        
                        </ul>
                      </li>
             -->
            
			
			
			
			 
			
			
         
            
            
			
			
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
<!--         <li><a href="<?php echo base_url('auth/create_user')?>">Tambah User</a></li>
        <li><a href="<?php echo base_url('auth/')?>">Setup User</a></li> -->
         <li class="divider"></li>
        <li><a href="<?php echo base_url('auth/change_password')?>"><i class="icon-th-large "></i> Ubah Password</a></li>
         <li class="divider"></li>
        <li><a href="<?php echo base_url('auth/logout')?>">Logout</a></li>
    </ul>
</li>

            
        <?php }?>   
                </ul>

             

        </div>
      </div>
      </nav>