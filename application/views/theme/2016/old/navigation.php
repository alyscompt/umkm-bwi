<div class="navbar navbar-inverse">
     
	  <div class="content">
        <div class="navbar-header">
          <a href="<?php echo base_url();?>" class="navbar-brand">Home</a>
          <button class="navbar-toggle" type="button" data-toggle="collapse" data-target="#navbar-main">
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
        </div>
        <div class="navbar-collapse collapse" id="navbar-main">
          <ul class="nav navbar-nav">
		     <li>
              <a href="<?php echo base_url();?>"><i class="glyphicon glyphicon-object-align-horizontal"></i>&nbsp; PDRB</a>
            </li>
            <li class="dropdown">
              <a class="dropdown-toggle" data-toggle="dropdown" href="#" id="themes"><i class="glyphicon glyphicon-object-align-left"></i>&nbsp; Kinerja Ekonomi <span class="caret"></span></a>
              <ul class="dropdown-menu" aria-labelledby="themes">
                
                <li class="divider"></li>
                <li><a href="<?php echo base_url();?>ekonomi/main/perbankan"><i class="glyphicon glyphicon-chevron-right"></i>&nbsp; Kinerja Perbankan</a></li>
				<li><a href="<?php echo base_url();?>ekonomi/main/pembangunan"><i class="glyphicon glyphicon-chevron-right"></i>&nbsp; Indikator Pembangunan</a></li>
				<li><a href="<?php echo base_url();?>ekonomi/main/investasi"><i class="glyphicon glyphicon-chevron-right"></i>&nbsp; Informasi Investasi</a></li>
                <li><a href="<?php echo base_url();?>"><i class="glyphicon glyphicon-chevron-right"></i>&nbsp; Realisasi Investasi</a></li>
                
              </ul>
            </li>
			
			<li class="dropdown">
              <a class="dropdown-toggle" data-toggle="dropdown" href="#" id="themes"><i class="glyphicon glyphicon-object-align-left"></i>&nbsp; Buffer Stock <span class="caret"></span></a>
              <ul class="dropdown-menu" aria-labelledby="themes">
                <li class="divider"></li>
                <li><a href="<?php echo base_url();?>ekonomi/main/buffer_stock_pertanian"><i class="glyphicon glyphicon-chevron-right"></i>&nbsp; Bidang Pertanian</a></li>
				<li><a href="<?php echo base_url();?>"><i class="glyphicon glyphicon-chevron-right"></i>&nbsp; Bidang Perikanan</a></li>
                <li><a href="<?php echo base_url();?>"><i class="glyphicon glyphicon-chevron-right"></i>&nbsp; Bidang Perdagangan</a></li>
                <li><a href="<?php echo base_url();?>"><i class="glyphicon glyphicon-chevron-right"></i>&nbsp; Bidang Peternakan</a></li>
				<li><a href="<?php echo base_url();?>"><i class="glyphicon glyphicon-chevron-right"></i>&nbsp; Bulog</a></li>
               
                
              </ul>
            </li>
         
            <li>
              <a href="<?php echo base_url();?>ekonomi/main/inflasi"><i class="glyphicon glyphicon-object-align-horizontal"></i>&nbsp; Inflasi</a>
            </li>
            <li>
              <a href="<?php echo base_url();?>ekonomi/main/gallery" id="download"><i class="glyphicon glyphicon-picture"></i>&nbsp; Gallery</a>
            </li>
			
			
          </ul>

          <ul class="nav navbar-nav navbar-right">
                     <?php if (!$this->ion_auth->logged_in())
		{?>         
            <li><a class="btn btn-success" href="<?php echo base_url()?>auth/login"><i class="glyphicon glyphicon-user glyphicon-white"></i>&nbsp; Login</a></li>	
        <?php }else{?>
		<li>
					
				</li>
		
                       
        
            <li><a href="<?php echo base_url('auth/logout')?>"><i class="glyphicon glyphicon-off glyphicon-white"></i> Logout</a></li>
        <?php }?>   
                </ul>   

        </div>
      </div>
      </div>