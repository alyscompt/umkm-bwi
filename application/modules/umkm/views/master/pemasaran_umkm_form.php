<?php defined('BASEPATH') OR exit('No direct script access allowed');?>

<div class="row">
        <div class="col-md-12">       
        <div class="panel panel-primary">
  <div class="panel-heading" style="background-color:#D6A431;">FORM UMKM PRODUKSI</div>
  <div class="panel-body">
  
  <?php echo form_open('umkm/admin/form_umkm_pemasaran/'.$detail_umkm->ID.'/'.$umkm->ID, 'class="form-horizontal"  name="" data-pjax') ?>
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
    <td width="20"></td>
    <td><?php echo $this->fungsi->build_select_year_banyak('TAHUN','name="TAHUN" class="form-control"',$tahun_berdiri);?></td>
  </tr>
  
  <tr>
    <td width="150" class="span3">KELOMPOK PRODUK</td>
    <td width="20">:</td>
    <td>	
	<textarea class="form-control" name="Kelompok_Produk" value="<?php echo set_value('Kelompok_Produk', !empty($umkm->Kelompok_Produk) ? $umkm->Kelompok_Produk : '');?>" ><?php echo set_value('Kelompok_Produk', !empty($umkm->Kelompok_Produk) ? $umkm->Kelompok_Produk : '');?></textarea>
	 
	</td>
  </tr>
  <tr>
    <td width="150" class="span3">JENIS PRODUK</td>
    <td width="20">:</td>
    <td>	
	<textarea class="form-control" name="Jenis_Produk" value="<?php echo set_value('Jenis_Produk', !empty($umkm->Jenis_Produk) ? $umkm->Jenis_Produk : '');?>" ><?php echo set_value('Jenis_Produk', !empty($umkm->Jenis_Produk) ? $umkm->Jenis_Produk : '');?></textarea>
	 
	</td>
  </tr>
  
   <tr>
    <td width="150" class="span3">AREA PEMASARAN </td>
    <td width="20">:</td>
    <td>	
	 <?php echo form_dropdown('Area_Pemasaran',array('Persentase Lokal'=>'Persentase Lokal','Regional'=>'Regional','Nasional'=>'Nasional','Ekspor'=>'Ekspor'),$umkm->Area_Pemasaran,'id="Area_Pemasaran" class="form-control"');?>	
	
	 
	</td>
  </tr>
  <tr>
    <td width="150" class="span3">VOLUME PENJUALAN</td>
    <td width="20">:</td>
    <td>	
	<input class="form-control" id="" name="Volume_Penjualan"  type="text" value="<?php echo set_value('Volume_Penjualan', !empty($umkm->Volume_Penjualan) ? $umkm->Volume_Penjualan : '');?>" />
	 
	</td>
  </tr>
   <tr>
    <td width="150" class="span3">NILAI PENJUALAN</td>
    <td width="20">:</td>
    <td>	
	<input class="form-control" id="" name="Nilai_Penjualan"  type="text" value="<?php echo set_value('Nilai_Penjualan', !empty($umkm->Nilai_Penjualan) ? $umkm->Nilai_Penjualan : '');?>" />
	 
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
  
  




