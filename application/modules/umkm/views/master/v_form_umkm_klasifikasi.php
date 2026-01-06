<?php defined('BASEPATH') OR exit('No direct script access allowed');?>

<div class="row">
        <div class="col-md-12">       
        <div class="panel panel-primary">
  <div class="panel-heading" style="background-color:#D6A431;">FORM UMKM KLASIFIKASI</div>
  <div class="panel-body">
  
  <?php echo form_open('umkm/admin/form_umkm_klasifikasi/'.$detail_umkm->ID.'/'.$umkm->ID, 'class="form-horizontal"  name="" data-pjax') ?>
  <div class="row">
   <div class="col-md-12">

<table width="100%" border="0" style="vertical-align:top">
 
  
  
   <tr>
    <td width="150" style="font-weight:bold"></td>
    <td width="20"></td>
    <td><HR/></td>
  </tr>
<tr>
    <td width="150">ASSET</td>
    <td width="20">:</td>
    <td>
     <textarea class="form-control" name="ASSET" value="<?php echo set_value('ASSET', !empty($umkm->ASSET) ? $umkm->ASSET : '');?>" ><?php echo set_value('ASSET', !empty($umkm->ASSET) ? $umkm->ASSET : '');?></textarea> 
   </td>
  </tr>
  <tr>
    <td width="150">NILAI JUAL</td>
    <td width="20">:</td>
    <td>
     <textarea class="form-control" name="NILAI_JUAL" value="<?php echo set_value('NILAI_JUAL', !empty($umkm->NILAI_JUAL) ? $umkm->NILAI_JUAL : '');?>" ><?php echo set_value('NILAI_JUAL', !empty($umkm->NILAI_JUAL) ? $umkm->NILAI_JUAL : '');?></textarea> 
   </td>
  </tr>
  <tr>
    <td width="150">KLASIFIKASI</td>
    <td width="20">:</td>
    <td>
     <textarea class="form-control" name="KLASIFIKASI" value="<?php echo set_value('KLASIFIKASI', !empty($umkm->KLASIFIKASI) ? $umkm->KLASIFIKASI : '');?>" ><?php echo set_value('KLASIFIKASI', !empty($umkm->KLASIFIKASI) ? $umkm->KLASIFIKASI : '');?></textarea> 
   </td>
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
    <td width="20"></td>
    <td><?php echo $this->fungsi->build_select_year_banyak('TAHUN','name="TAHUN" class="form-control"',$tahun_berdiri);?></td>
  </tr>
  
  
  
  
  <tr>
    <td width="70"><br /></td>
    <td width="5"><br /></td>
    <td><br /></td>
  </tr>
    <tr>
    <td width="70"><br /></td>
    <td width="5"><br /></td>
    <td><br /></td>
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
  
  




