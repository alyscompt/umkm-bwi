<?php defined('BASEPATH') OR exit('No direct script access allowed');?>

<div class="row">
        <div class="col-md-12">       
        <div class="panel panel-primary">
  <div class="panel-heading" style="background-color:#D6A431;">FORM UMKM PRODUKSI</div>
  <div class="panel-body">
  
  <?php echo form_open('umkm/admin/form_umkm_produksi/'.$detail_umkm->ID.'/'.$umkm->ID, 'class="form-horizontal"  name="" data-pjax') ?>
  <div class="row">
   <div class="col-md-12">

<table width="100%" border="0" style="vertical-align:top">
 
  
  
   <tr>
    <td width="250" style="font-weight:bold"></td>
    <td width="20"></td>
    <td><HR/></td>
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
    <td width="70"></td>
    <td width="5"></td>
    <td><hr /></td>
  </tr>
   
</table>
</div>
</div>
<div class="row">
   <div class="">
<div class="col-md-6">
<table width="100%" border="0" style="vertical-align:top">
 
  
  
   <tr>
    <td width="250" style="font-weight:bold">PRODUKSI UTAMA SATU</td>
    <td width="20"></td>
    <td style="font-weight:bold"></td>
  </tr>

  
  <tr>
    <td width="150" class="span3">KELOMPOK PRODUKSI</td>
    <td width="20">:</td>
    <td>	
	<textarea class="form-control" name="KLPK_PRODUK_SATU" value="<?php echo set_value('KLPK_PRODUK_SATU', !empty($umkm->KLPK_PRODUK_SATU) ? $umkm->KLPK_PRODUK_SATU : '');?>" ><?php echo set_value('KLPK_PRODUK_SATU', !empty($umkm->KLPK_PRODUK_SATU) ? $umkm->KLPK_PRODUK_SATU : '');?></textarea>
	 
	</td>
  </tr>
  
	<tr>
    <td width="150">JENIS PRODUKSI</td>
    <td width="20">:</td>
    <td>
	<textarea class="form-control" name="JNS_PRODUK_SATU" value="<?php echo set_value('JNS_PRODUK_SATU', !empty($umkm->JNS_PRODUK_SATU) ? $umkm->JNS_PRODUK_SATU : '');?>" ><?php echo set_value('JNS_PRODUK_SATU', !empty($umkm->JNS_PRODUK_SATU) ? $umkm->JNS_PRODUK_SATU : '');?></textarea>
	</td>
	</tr>
  
  
  
  <tr>
    <td width="150" style="">DESKRIPSI PRODUKSI</td>
      <td width="20">:</td>
    <td>
	<textarea class="form-control" name="DESC_PRODUK_SATU" value="<?php echo set_value('DESC_PRODUK_SATU', !empty($umkm->DESC_PRODUK_SATU) ? $umkm->DESC_PRODUK_SATU : '');?>" ><?php echo set_value('DESC_PRODUK_SATU', !empty($umkm->DESC_PRODUK_SATU) ? $umkm->DESC_PRODUK_SATU : '');?></textarea>
	</td>
  </tr>
  
  
  <tr>
    <td width="150" class="span3">KAPASITAS PRODUKSI</td>
    <td width="20">:</td>
    <td>	
	<textarea class="form-control" name="Kapasitas_Produksi_SATU" value="<?php echo set_value('Kapasitas_Produksi_SATU', !empty($umkm->Kapasitas_Produksi_SATU) ? $umkm->Kapasitas_Produksi_SATU : '');?>" ><?php echo set_value('Kapasitas_Produksi_SATU', !empty($umkm->Kapasitas_Produksi_SATU) ? $umkm->Kapasitas_Produksi_SATU : '');?></textarea>
	 
	</td>
  </tr>
  
	<tr>
    <td width="150">VOLUME PRODUKSI</td>
    <td width="20">:</td>
    <td>
	<textarea class="form-control" name="Volume_Produksi_SATU" value="<?php echo set_value('Volume_Produksi_SATU', !empty($umkm->Volume_Produksi_SATU) ? $umkm->Volume_Produksi_SATU : '');?>" ><?php echo set_value('Volume_Produksi_SATU', !empty($umkm->Volume_Produksi_SATU) ? $umkm->Volume_Produksi_SATU : '');?></textarea>
	</td>
	</tr>
  
  
  
  <tr>
    <td width="150" style="">NILAI PRODUKSI</td>
    <td width="20">:</td>
    <td>
	<textarea class="form-control" name="Nilai_Produksi_SATU" value="<?php echo set_value('Nilai_Produksi_SATU', !empty($umkm->Nilai_Produksi_SATU) ? $umkm->Nilai_Produksi_SATU : '');?>" ><?php echo set_value('Nilai_Produksi_SATU', !empty($umkm->Nilai_Produksi_SATU) ? $umkm->Nilai_Produksi_SATU : '');?></textarea>
	</td>
  </tr>
  
  <tr>
    <td width="150" style="">JENIS BAHAN BAKU UTAMA</td>
    <td width="20">:</td>
    <td>
	<textarea class="form-control" name="Jenis_Bahan_Baku_Utama_SATU" value="<?php echo set_value('Jenis_Bahan_Baku_Utama_SATU', !empty($umkm->Jenis_Bahan_Baku_Utama_SATU) ? $umkm->Jenis_Bahan_Baku_Utama_SATU : '');?>" ><?php echo set_value('Jenis_Bahan_Baku_Utama_SATU', !empty($umkm->Jenis_Bahan_Baku_Utama_SATU) ? $umkm->Jenis_Bahan_Baku_Utama_SATU : '');?></textarea>
	</td>
  </tr>
  <tr>
    <td width="150" style="">VOLUME BAHAN BAKU UTAMA</td>
    <td width="20">:</td>
    <td>
	<textarea class="form-control" name="Volume_Bahan_Baku_Utama_SATU" value="<?php echo set_value('Volume_Bahan_Baku_Utama_SATU', !empty($umkm->Volume_Bahan_Baku_Utama_SATU) ? $umkm->Volume_Bahan_Baku_Utama_SATU : '');?>" ><?php echo set_value('Volume_Bahan_Baku_Utama_SATU', !empty($umkm->Volume_Bahan_Baku_Utama_SATU) ? $umkm->Volume_Bahan_Baku_Utama_SATU : '');?></textarea>
	</td>
  </tr>
  
  <tr>
    <td width="150" style="">NILAI BAHAN BAKU UTAMA</td>
    <td width="20">:</td>
    <td>
	<textarea class="form-control" name="Nilai_Bahan_Baku_Utama_SATU" value="<?php echo set_value('Nilai_Bahan_Baku_Utama_SATU', !empty($umkm->Nilai_Bahan_Baku_Utama_SATU) ? $umkm->Nilai_Bahan_Baku_Utama_SATU : '');?>" ><?php echo set_value('Nilai_Bahan_Baku_Utama_SATU', !empty($umkm->Nilai_Bahan_Baku_Utama_SATU) ? $umkm->Nilai_Bahan_Baku_Utama_SATU : '');?></textarea>
	</td>
  </tr>
  <tr>
    <td width="150" style="">JENIS ENERGI</td>
    <td width="20">:</td>
    <td>
	<textarea class="form-control" name="Jenis_Energi_SATU" value="<?php echo set_value('Jenis_Energi_SATU', !empty($umkm->Jenis_Energi_SATU) ? $umkm->Jenis_Energi_SATU : '');?>" ><?php echo set_value('Jenis_Energi_SATU', !empty($umkm->Jenis_Energi_SATU) ? $umkm->Jenis_Energi_SATU : '');?></textarea>
	</td>
  </tr>
  <tr>
    <td width="150" style="">VOLUME PENGGUNAAN ENERGI</td>
    <td width="20">:</td>
    <td>
	<textarea class="form-control" name="Volume_Penggunaan_Energi_SATU" value="<?php echo set_value('Volume_Penggunaan_Energi_SATU', !empty($umkm->Volume_Penggunaan_Energi_SATU) ? $umkm->Volume_Penggunaan_Energi_SATU : '');?>" ><?php echo set_value('Volume_Penggunaan_Energi_SATU', !empty($umkm->Volume_Penggunaan_Energi_SATU) ? $umkm->Volume_Penggunaan_Energi_SATU : '');?></textarea>
	</td>
  </tr>
  <tr>
    <td width="150" style="">NILAI PENGGUNAAN ENERGI</td>
    <td width="20">:</td>
    <td>
	<textarea class="form-control" name="Nilai_Penggunaan_Energi_SATU" value="<?php echo set_value('Nilai_Penggunaan_Energi_SATU', !empty($umkm->Nilai_Penggunaan_Energi_SATU) ? $umkm->Nilai_Penggunaan_Energi_SATU : '');?>" ><?php echo set_value('Nilai_Penggunaan_Energi_SATU', !empty($umkm->Nilai_Penggunaan_Energi_SATU) ? $umkm->Nilai_Penggunaan_Energi_SATU : '');?></textarea>
	</td>
  </tr>
   <tr>
    <td width="70"><br /></td>
    <td width="5"><br /></td>
    <td><hr /></td>
  </tr>
  </table>
  </div>
  <div class="col-md-6">
  <table width="100%" border="0" style="vertical-align:top">
  <!-- PRODUK DUA -->
   <tr>
    <td width="250" style="font-weight:bold">PRODUKSI UTAMA DUA</td>
    <td width="20"></td>
    <td style="font-weight:bold"></td>
  </tr>

  
  <tr>
    <td width="150" class="span3">KELOMPOK PRODUKSI</td>
    <td width="20">:</td>
    <td>	
	<textarea class="form-control" name="KLPK_PRODUK_DUA" value="<?php echo set_value('KLPK_PRODUK_DUA', !empty($umkm->KLPK_PRODUK_DUA) ? $umkm->KLPK_PRODUK_DUA : '');?>" ><?php echo set_value('KLPK_PRODUK_DUA', !empty($umkm->KLPK_PRODUK_DUA) ? $umkm->KLPK_PRODUK_DUA : '');?></textarea>
	 
	</td>
  </tr>
  
	<tr>
    <td width="150">JENIS PRODUKSI</td>
    <td width="20">:</td>
    <td>
	<textarea class="form-control" name="JNS_PRODUK_DUA" value="<?php echo set_value('JNS_PRODUK_DUA', !empty($umkm->JNS_PRODUK_DUA) ? $umkm->JNS_PRODUK_DUA : '');?>" ><?php echo set_value('JNS_PRODUK_DUA', !empty($umkm->JNS_PRODUK_DUA) ? $umkm->JNS_PRODUK_DUA : '');?></textarea>
	</td>
	</tr>
  
  
  
  <tr>
    <td width="150" style="">DESKRIPSI PRODUKSI</td>
      <td width="20">:</td>
    <td>
	<textarea class="form-control" name="DESC_PRODUK_DUA" value="<?php echo set_value('DESC_PRODUK_DUA', !empty($umkm->DESC_PRODUK_DUA) ? $umkm->DESC_PRODUK_DUA : '');?>" ><?php echo set_value('DESC_PRODUK_DUA', !empty($umkm->DESC_PRODUK_DUA) ? $umkm->DESC_PRODUK_DUA : '');?></textarea>
	</td>
  </tr>
  
  
  <tr>
    <td width="150" class="span3">KAPASITAS PRODUKSI</td>
    <td width="20">:</td>
    <td>	
	<textarea class="form-control" name="Kapasitas_Produksi_DUA" value="<?php echo set_value('Kapasitas_Produksi_DUA', !empty($umkm->Kapasitas_Produksi_DUA) ? $umkm->Kapasitas_Produksi_DUA : '');?>" ><?php echo set_value('Kapasitas_Produksi_DUA', !empty($umkm->Kapasitas_Produksi_DUA) ? $umkm->Kapasitas_Produksi_DUA : '');?></textarea>
	 
	</td>
  </tr>
  
	<tr>
    <td width="150">VOLUME PRODUKSI</td>
    <td width="20">:</td>
    <td>
	<textarea class="form-control" name="Volume_Produksi_DUA" value="<?php echo set_value('Volume_Produksi_DUA', !empty($umkm->Volume_Produksi_DUA) ? $umkm->Volume_Produksi_DUA : '');?>" ><?php echo set_value('Volume_Produksi_DUA', !empty($umkm->Volume_Produksi_DUA) ? $umkm->Volume_Produksi_DUA : '');?></textarea>
	</td>
	</tr>
  
  
  
  <tr>
    <td width="150" style="">NILAI PRODUKSI</td>
    <td width="20">:</td>
    <td>
	<textarea class="form-control" name="Nilai_Produksi_DUA" value="<?php echo set_value('Nilai_Produksi_DUA', !empty($umkm->Nilai_Produksi_DUA) ? $umkm->Nilai_Produksi_DUA : '');?>" ><?php echo set_value('Nilai_Produksi_DUA', !empty($umkm->Nilai_Produksi_DUA) ? $umkm->Nilai_Produksi_DUA : '');?></textarea>
	</td>
  </tr>
  
  <tr>
    <td width="150" style="">JENIS BAHAN BAKU UTAMA</td>
    <td width="20">:</td>
    <td>
	<textarea class="form-control" name="Jenis_Bahan_Baku_Utama_DUA" value="<?php echo set_value('Jenis_Bahan_Baku_Utama_DUA', !empty($umkm->Jenis_Bahan_Baku_Utama_DUA) ? $umkm->Jenis_Bahan_Baku_Utama_DUA : '');?>" ><?php echo set_value('Jenis_Bahan_Baku_Utama_DUA', !empty($umkm->Jenis_Bahan_Baku_Utama_DUA) ? $umkm->Jenis_Bahan_Baku_Utama_DUA : '');?></textarea>
	</td>
  </tr>
  <tr>
    <td width="150" style="">VOLUME BAHAN BAKU UTAMA</td>
    <td width="20">:</td>
    <td>
	<textarea class="form-control" name="Volume_Bahan_Baku_Utama_DUA" value="<?php echo set_value('Volume_Bahan_Baku_Utama_DUA', !empty($umkm->Volume_Bahan_Baku_Utama_DUA) ? $umkm->Volume_Bahan_Baku_Utama_DUA : '');?>" ><?php echo set_value('Volume_Bahan_Baku_Utama_DUA', !empty($umkm->Volume_Bahan_Baku_Utama_DUA) ? $umkm->Volume_Bahan_Baku_Utama_DUA : '');?></textarea>
	</td>
  </tr>
  
  <tr>
    <td width="150" style="">NILAI BAHAN BAKU UTAMA</td>
    <td width="20">:</td>
    <td>
	<textarea class="form-control" name="Nilai_Bahan_Baku_Utama_DUA" value="<?php echo set_value('Nilai_Bahan_Baku_Utama_DUA', !empty($umkm->Nilai_Bahan_Baku_Utama_DUA) ? $umkm->Nilai_Bahan_Baku_Utama_DUA : '');?>" ><?php echo set_value('Nilai_Bahan_Baku_Utama_DUA', !empty($umkm->Nilai_Bahan_Baku_Utama_DUA) ? $umkm->Nilai_Bahan_Baku_Utama_DUA : '');?></textarea>
	</td>
  </tr>
  <tr>
    <td width="150" style="">JENIS ENERGI</td>
    <td width="20">:</td>
    <td>
	<textarea class="form-control" name="Jenis_Energi_DUA" value="<?php echo set_value('Jenis_Energi_DUA', !empty($umkm->Jenis_Energi_DUA) ? $umkm->Jenis_Energi_DUA : '');?>" ><?php echo set_value('Jenis_Energi_DUA', !empty($umkm->Jenis_Energi_DUA) ? $umkm->Jenis_Energi_DUA : '');?></textarea>
	</td>
  </tr>
  <tr>
    <td width="150" style="">VOLUME PENGGUNAAN ENERGI</td>
    <td width="20">:</td>
    <td>
	<textarea class="form-control" name="Volume_Penggunaan_Energi_DUA" value="<?php echo set_value('Volume_Penggunaan_Energi_DUA', !empty($umkm->Volume_Penggunaan_Energi_DUA) ? $umkm->Volume_Penggunaan_Energi_DUA : '');?>" ><?php echo set_value('Volume_Penggunaan_Energi_DUA', !empty($umkm->Volume_Penggunaan_Energi_DUA) ? $umkm->Volume_Penggunaan_Energi_DUA : '');?></textarea>
	</td>
  </tr>
  <tr>
    <td width="150" style="">NILAI PENGGUNAAN ENERGI</td>
    <td width="20">:</td>
    <td>
	<textarea class="form-control" name="Nilai_Penggunaan_Energi_DUA" value="<?php echo set_value('Nilai_Penggunaan_Energi_DUA', !empty($umkm->Nilai_Penggunaan_Energi_DUA) ? $umkm->Nilai_Penggunaan_Energi_DUA : '');?>" ><?php echo set_value('Nilai_Penggunaan_Energi_DUA', !empty($umkm->Nilai_Penggunaan_Energi_DUA) ? $umkm->Nilai_Penggunaan_Energi_DUA : '');?></textarea>
	</td>
  </tr>
  <tr>
    <td width="70"><br /></td>
    <td width="5"><br /></td>
    <td><hr /></td>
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




