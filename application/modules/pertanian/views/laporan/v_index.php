<?php defined('BASEPATH') OR exit('No direct script access allowed');?>

  
  
    
  <div class="row">
        <div class="col-md-12">
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Form Eksekusi Data Laporan Pertanian</h3>
            </div>          
            <div class="content">

			
			


<?php echo form_open_multipart('pertanian/admin/laporan_pdf','target="_blank"');?>
<table class="table" style="font-weight:bold; font-size:16px;">
<tr>
<td>Jenis Produksi</td>
<td>:</td>
<td><?php  echo form_dropdown('kode_produksi',$list_produksi,'','id="kode_produksi" class=" form-control"'); ?></td>
</tr>
<tr>
<td>Kecamatan</td>
<td>:</td>
<td><?php  echo form_dropdown('kode_kec',$list_wilayah,'','id="kode_kec" class=" form-control"'); ?></td>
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
<td></td>
<td></td>
<td> <input type="submit" class="btn btn-primary" value="Cek" /></td>
</tr>
</table>



	


  
  
  
  
  
  

   

 


	
	 
	 
	 







<?php echo form_close();?>
			
			</div></div></div></div>