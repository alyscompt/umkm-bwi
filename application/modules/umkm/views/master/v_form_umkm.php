<?php defined('BASEPATH') OR exit('No direct script access allowed');?>

<div class="row">
        <div class="col-md-12">       
        <div class="panel panel-primary">
  <div class="panel-heading" style="background-color:#D6A431;">FORM UMKM KELEMBAGAAN</div>
  <div class="panel-body">
  
  <?php echo form_open('umkm/admin/form_umkm/'.$umkm->ID, 'class="form-horizontal"  name="" data-pjax') ?>
  <div class="row">
  <div class="col-lg-6">

<table width="100%" border="0" style="vertical-align:top">

<tr>
    <td width="150">NAMA USAHA</td>
    <td width="20">:</td>
    <td><input class="form-control" id="" name="NAMA_USAHA"  type="text" value="<?php echo set_value('NAMA_USAHA', !empty($umkm->NAMA_USAHA) ? $umkm->NAMA_USAHA : '');?>" /></td>
  </tr>
<tr>
    <td width="150">NAMA PEMILIK</td>
    <td width="20">:</td>
    <td><input class="form-control" id="" name="NAMA_PEMILIK"  type="text" value="<?php echo set_value('NAMA_PEMILIK', !empty($umkm->NAMA_PEMILIK) ? $umkm->NAMA_PEMILIK : '');?>" /></td>
  </tr>
  
<tr>
    <td width="150">ALAMAT LENGKAP</td>
    <td width="20">:</td>
    <td>
     <textarea class="form-control" name="ALAMAT" value="<?php echo set_value('ALAMAT', !empty($umkm->ALAMAT) ? $umkm->ALAMAT : '');?>" ><?php echo set_value('ALAMAT', !empty($umkm->ALAMAT) ? $umkm->ALAMAT : '');?></textarea> 
   </td>
  </tr>
<tr>
    <td width="150" class="span3">KECAMATAN </td>
    <td width="20">:</td>
    <td>	
	 <?php echo form_dropdown('NO_KEC',$list_kec,$umkm->NO_KEC,'id="NO_KEC" class="form-control"');?>		
	</td>
  </tr>
  
	<tr>
    <td width="150">DES/KEL</td>
    <td width="20">:</td>
    <td>
	<select name="NO_KEL" id="NO_KEL" class="form-control" value="<?php echo set_value('NO_KEL',$list_kel,$umkm->NO_KEL,'class="span12"'); ?>">
									<option value="<?php if($umkm->NO_KEL != '') echo $umkm->NO_KEL;?>">
									<?php if($umkm->NO_KEL != '') echo $umkm->NAMA_KEL;?></option>
									<option value="">- Pilih -</option>
								</select>
	</td>
	</tr>
  
  
  <tr>
    <td width="150">NO TELP</td>
    <td width="20">:</td>
    <td><input class="form-control" id="" name="NO_TELP"  type="text" value="<?php echo set_value('NO_TELP', !empty($umkm->NO_TELP) ? $umkm->NO_TELP : '');?>" /></td>
  </tr>

<tr>
    <td width="150">EMAIL</td>
    <td width="20">:</td>
    <td><input class="form-control" id="" name="EMAIL"  type="text" value="<?php echo set_value('EMAIL', !empty($umkm->EMAIL) ? $umkm->EMAIL : '');?>" /></td>
  </tr>
  
 
 <tr>
    <td width="150" class="span3">KBLI </td>
    <td width="20">:</td>
    <td>	
	 <?php echo form_dropdown('KODE_KBLI',$list_kbli,$umkm->KODE_KBLI,'id="KODE_KBLI" class="form-control"');?>		
	</td>
  </tr>
  
	<tr>
    <td width="150">KBLI SUB</td>
    <td width="20">:</td>
    <td>
	<select name="KODE_KBLI_SUB" id="KODE_KBLI_SUB" class="form-control" value="<?php echo set_value('KODE_KBLI_SUB',$list_kbli_sub,$umkm->KODE_KBLI_SUB,'class="span12"'); ?>">
									<option value="<?php if($umkm->KODE_KBLI_SUB != '') echo $umkm->KODE_KBLI_SUB;?>">
									<?php if($umkm->KODE_KBLI_SUB != '') echo $umkm->KAT_KBLI;?></option>
									<option value="">- Pilih -</option>
								</select>
	</td>
	</tr>
  
  </table>
</div>
<div class="col-lg-6">
<table width="100%" border="0" style="vertical-align:top">
 <tr>
    <td width="150" style="font-weight:bold">CONTACT PERSON</td>
    <td width="20"></td>
    <td><HR/></td>
  </tr>
  <tr>
    <td width="150">NAMA</td>
    <td width="20">:</td>
    <td><input class="form-control" id="" name="CP_NAMA"  type="text" value="<?php echo set_value('CP_NAMA', !empty($umkm->CP_NAMA) ? $umkm->CP_NAMA : '');?>" /></td>
  </tr>
  <tr>
    <td width="150">NO TELP</td>
    <td width="20">:</td>
    <td><input class="form-control" id="" name="CP_TELP"  type="text" value="<?php echo set_value('CP_TELP', !empty($umkm->CP_TELP) ? $umkm->CP_TELP : '');?>" /></td>
  </tr>
   <tr>
    <td width="150" style="font-weight:bold"></td>
    <td width="20"></td>
    <td><HR/></td>
  </tr>
<tr>
    <td width="150">DESKRIPSI USAHA</td>
    <td width="20">:</td>
    <td>
     <textarea class="form-control" name="DESC_USAHA" value="<?php echo set_value('DESC_USAHA', !empty($umkm->DESC_USAHA) ? $umkm->DESC_USAHA : '');?>" ><?php echo set_value('DESC_USAHA', !empty($umkm->DESC_USAHA) ? $umkm->DESC_USAHA : '');?></textarea> 
   </td>
  </tr>
  <tr>
    <td width="150">Perizinan yang dimiliki</td>
    <td width="20">:</td>
    <td>
     <textarea class="form-control" name="IZIN_JNS" value="<?php echo set_value('IZIN_JNS', !empty($umkm->IZIN_JNS) ? $umkm->IZIN_JNS : '');?>" ><?php echo set_value('IZIN_JNS', !empty($umkm->IZIN_JNS) ? $umkm->IZIN_JNS : '');?></textarea> 
   </td>
  </tr>
  <tr>
    <td width="150" class="span3">Status Usaha (Aktif / Tidak Aktif)  </td>
    <td width="20">:</td>
    <td>	
	 <?php echo form_dropdown('STATUS_USAHA',array('1'=>'Aktif','2'=>'Tidak Aktif'),$umkm->STATUS_USAHA,'id="STATUS_USAHA" class="form-control"');?>		
	</td>
  </tr>
  
   <?php
  $tahun_berdiri = '';
  if($umkm->THN_BERDIRI)
  {
  		 $tahun_berdiri = $umkm->THN_BERDIRI;
  }
  else
  {
  		 $tahun_berdiri = date('Y',strtotime('NOW'));
  }
  ?>
  <tr>
    <td width="150" style="">TAHUN BERDIRI</td>
    <td width="20"></td>
    <td><?php echo $this->fungsi->build_select_year_banyak('THN_BERDIRI','name="THN_BERDIRI" class="form-control"',$tahun_berdiri);?></td>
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
  
  <script language="javascript">
	$(document).ready(function(){		
		
		$('#NO_KEC').change(function(){
			$.post("<?php echo base_url();?>umkm/admin/get_deskel/"+$('#NO_KEC').val(),{},function(obj){
				$('#NO_KEL').html(obj);
			});
		});
	});
	
	$(document).ready(function(){		
		
		$('#KODE_KBLI').change(function(){
			$.post("<?php echo base_url();?>umkm/admin/get_kbli/"+$('#KODE_KBLI').val(),{},function(obj){
				$('#KODE_KBLI_SUB').html(obj);
			});
		});
	});
	
	
	</script>




