<?php defined('BASEPATH') OR exit('No direct script access allowed');?>

  
  
    
  <div class="row">
        <div class="col-md-12">
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Form Import Data Perikanan</h3>
            </div>          
            <div class="content">

			
			


<?php echo form_open_multipart('perikanan/admin/do_upload');?>
<table class="table" style="font-weight:bold; font-size:16px;">
<tr>
<td>Jenis Produksi</td>
<td>:</td>
<td><?php  echo form_dropdown('kode_produksi',$list_produksi,'','id="kode_produksi" class=" form-control"'); ?></td>
</tr>
<tr>
<td>Kecamatan</td>
<td>:</td>
<td><?php  echo form_dropdown('kode_wil',$list_wilayah,'','id="kode_wil" class=" form-control"'); ?></td>
</tr>
<tr>
<td>Bulan</td>
<td>:</td>
<td> <?php  echo $this->fungsi->build_select_month('bulan','id="bulan" class=" form-control" onchange="get_ms_list()"',date('m',strtotime('NOW'))); ?></td>
</tr>
<tr>
<td>Tahun</td>
<td>:</td>
<td> <?php  echo $this->fungsi->build_select_year('tahun','id="tahun" class=" form-control" onchange="get_ms_list()"',date('Y',strtotime('NOW'))); ?></td>
</tr>
<tr>
<td>Sheet Ke-</td>
<td>:</td>
<td><?php  echo form_dropdown('sheet_pil',array('0'=>'1','1'=>'2','2'=>'3','3'=>'4','4'=>'5','5'=>'6','6'=>'7','7'=>'8','8'=>'9','9'=>'10'),'','id="sheet_pil" class=" form-control"'); ?></td>
</tr>
<tr>
<td>Upload Dokumen (.xls)</td>
<td>:</td>
<td> <input class="btn btn-success" type="file" id="file_upload" name="userfile" size="20" /></td>
</tr>
<tr>
<td></td>
<td></td>
<td> <input type="submit" class="btn btn-primary" value="Upload" /></td>
</tr>
</table>



	


  
  
  
  
  
  

   

 


	
	 
	 
	 







<?php echo form_close();?>
			
			</div></div></div></div>