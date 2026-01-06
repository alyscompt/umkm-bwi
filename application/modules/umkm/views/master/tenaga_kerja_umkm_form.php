<?php defined('BASEPATH') OR exit('No direct script access allowed');?>

<div class="row">
        <div class="col-md-12">       
        <div class="panel panel-primary">
  <div class="panel-heading" style="background-color:#D6A431;">FORM UMKM TENAGA KERJA</div>
  <div class="panel-body">
  
  <?php echo form_open('umkm/admin/form_umkm_tenaga_kerja/'.$detail_umkm->ID.'/'.$umkm->ID, 'class="form-horizontal"  name="" data-pjax') ?>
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
    <td width="150" class="span3">TENAGA LAKI_LAKI</td>
    <td width="20">:</td>
    <td>	
	<input class="form-control" id="" name="TNG_L"  type="text" value="<?php echo set_value('TNG_L', !empty($umkm->TNG_L) ? $umkm->TNG_L : '');?>" />
	 
	</td>
  </tr>
   <tr>
    <td width="150" class="span3">TENAGA PEREMPUAN</td>
    <td width="20">:</td>
    <td>	
	<input class="form-control" id="" name="TNG_P"  type="text" value="<?php echo set_value('TNG_P', !empty($umkm->TNG_P) ? $umkm->TNG_P : '');?>" />
	 
	</td>
  </tr>
  
  <tr>
    <td width="150" class="span3">JUMLAH PESERTA BPJS</td>
    <td width="20">:</td>
    <td>	
	<input class="form-control" id="" name="JML_BPJS_NAKER"  type="text" value="<?php echo set_value('JML_BPJS_NAKER', !empty($umkm->JML_BPJS_NAKER) ? $umkm->JML_BPJS_NAKER : '');?>" />
	 
	</td>
  </tr>
  <tr>
    <td width="70" style="font-weight:bold">PENDIDIKAN TENAGA KERJA ( JML )</td>
    <td width="5"></td>
    <td><hr /></td>
  </tr>
  
   <tr>
    <td width="150" class="span3">TIDAK LULUS</td>
    <td width="20">:</td>
    <td>	
	<input class="form-control" id="" name="JML_Tidak_Lulus"  type="text" value="<?php echo set_value('JML_Tidak_Lulus', !empty($umkm->JML_Tidak_Lulus) ? $umkm->JML_Tidak_Lulus : '');?>" />
	 
	</td>
  </tr>
  <tr>
    <td width="150" class="span3">SD</td>
    <td width="20">:</td>
    <td>	
	<input class="form-control" id="" name="JML_SD"  type="text" value="<?php echo set_value('JML_SD', !empty($umkm->JML_SD) ? $umkm->JML_SD : '');?>" />
	 
	</td>
  </tr>
  <tr>
    <td width="150" class="span3">SLTP</td>
    <td width="20">:</td>
    <td>	
	<input class="form-control" id="" name="JML_SLTP"  type="text" value="<?php echo set_value('JML_SLTP', !empty($umkm->JML_SLTP) ? $umkm->JML_SLTP : '');?>" />
	 
	</td>
  </tr>
  
  <tr>
    <td width="150" class="span3">SLTA</td>
    <td width="20">:</td>
    <td>	
	<input class="form-control" id="" name="JML_SLTA"  type="text" value="<?php echo set_value('JML_SLTA', !empty($umkm->JML_SLTA) ? $umkm->JML_SLTA : '');?>" />
	 
	</td>
  </tr>
  <tr>
    <td width="150" class="span3">DIPLOMA</td>
    <td width="20">:</td>
    <td>	
	<input class="form-control" id="" name="JML_Diploma"  type="text" value="<?php echo set_value('JML_Diploma', !empty($umkm->JML_Diploma) ? $umkm->JML_Diploma : '');?>" />
	 
	</td>
  </tr>
  <tr>
    <td width="150" class="span3">SARJANA</td>
    <td width="20">:</td>
    <td>	
	<input class="form-control" id="" name="JML_Sarjana"  type="text" value="<?php echo set_value('JML_Sarjana', !empty($umkm->JML_Sarjana) ? $umkm->JML_Sarjana : '');?>" />
	 
	</td>
  </tr>
  <tr>
    <td width="150" class="span3">> SARJANA</td>
    <td width="20">:</td>
    <td>	
	<input class="form-control" id="" name="JML_Diatas_Sarjana"  type="text" value="<?php echo set_value('JML_Diatas_Sarjana', !empty($umkm->JML_Diatas_Sarjana) ? $umkm->JML_Diatas_Sarjana : '');?>" />
	 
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
  
  




