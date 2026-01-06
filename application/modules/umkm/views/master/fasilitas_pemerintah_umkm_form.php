<?php defined('BASEPATH') OR exit('No direct script access allowed');?>

<div class="row">
        <div class="col-md-12">       
        <div class="panel panel-primary">
  <div class="panel-heading" style="background-color:#D6A431;">FORM UMKM TENAGA KERJA</div>
  <div class="panel-body">
  
  <?php echo form_open('umkm/admin/form_umkm_fasilitas_pemerintah/'.$detail_umkm->ID.'/'.$umkm->ID, 'class="form-horizontal"  name="" data-pjax') ?>
  <div class="row">
   <div class="col-md-12">

<table width="100%" border="0" style="vertical-align:top">
 
  
  
   <tr>
    <td width="250" style="font-weight:bold"></td>
    <td width="20"></td>
    <td><HR/></td>
  </tr>

  
  
  
	
  
  
   <?php
  $tahun_berdiri = '';
  if($umkm->TAHUN)
  {
  		 $tahun_berdiri = $umkm->TAHUN;
  }
  else
  {
  		 $tahun_berdiri = date('Y',strtotime('NOW'));
  }
  ?>
  <tr>
    <td width="150" style="">TAHUN</td>
    <td width="20">:</td>
    <td><?php echo $this->fungsi->build_select_year_banyak('TAHUN','name="TAHUN" class="form-control"',$tahun_berdiri);?></td>
  </tr>
  
  <tr>
    <td width="150" class="span3">PELATIHAN</td>
    <td width="20">:</td>
    <td>	
	<input class="form-control" id="" name="Pelatihan"  type="text" value="<?php echo set_value('Pelatihan', !empty($umkm->Pelatihan) ? $umkm->Pelatihan : '');?>" />
	 
	</td>
  </tr>
   <tr>
    <td width="150" class="span3">PENDAMPINGAN</td>
    <td width="20">:</td>
    <td>	
	<input class="form-control" id="" name="Pendampingan"  type="text" value="<?php echo set_value('Pendampingan', !empty($umkm->Pendampingan) ? $umkm->Pendampingan : '');?>" />
	 
	</td>
  </tr>
  
  <tr>
    <td width="150" class="span3">PERIJINAN</td>
    <td width="20">:</td>
    <td>	
	<input class="form-control" id="" name="Perijinan"  type="text" value="<?php echo set_value('Perijinan', !empty($umkm->Perijinan) ? $umkm->Perijinan : '');?>" />
	 
	</td>
  </tr>
  <tr>
    <td width="150" class="span3">SERTIFIKASI</td>
    <td width="20">:</td>
    <td>	
	<input class="form-control" id="" name="Sertifikasi"  type="text" value="<?php echo set_value('Sertifikasi', !empty($umkm->Sertifikasi) ? $umkm->Sertifikasi : '');?>" />
	 
	</td>
  </tr>
 <tr>
    <td width="150" class="span3">FASILITAS LAINNYA</td>
    <td width="20">:</td>
    <td>	
	<input class="form-control" id="" name="Fasilitasi_Lainnya"  type="text" value="<?php echo set_value('Fasilitasi_Lainnya', !empty($umkm->Fasilitasi_Lainnya) ? $umkm->Fasilitasi_Lainnya : '');?>" />
	 
	</td>
  </tr>
  <tr>
    <td width="70"></td>
    <td width="5"></td>
    <td><hr /></td>
  </tr>
   <tr>
    <td width="70"><br /></td>
    <td width="5"><br /></td>
    <td><hr /></td>
  </tr>
    
    <tr>
  	<td ></td>
	<td ></td>
	<td valign="bottom"><input class="btn btn-primary" type="submit" value="SIMPAN" /></td>
  </tr>
   
</table>
</div>
</div>

</form>
  
  </div></div></div></div>
  
  




