<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');?>

<table id="mytable" class="table table-bordered table-hover" style="height:100%">
    <tr>
		 <th width="20">NO</th>
        <th>NAMA USAHA</th>
		<th>KETERANGAN</th>      
        <th  width="240">AKSI</th>   
		 <th >TIME SERIES</th>   
         <th >CETAK</th>   
    </tr>
	<?php 
	$no=0;
	foreach($list as $isi) : $no++; ?>
	<tr>
	<td align="center"><?= $no ?></td>
	<td align="left"><?= $isi->NAMA_USAHA ?></td>
	<td align="left"><strong><?= $isi->NAMA_PEMILIK ?></strong> ( <?= $isi->ALAMAT ?> )</td>
	<td align="center">
	<div class="btn-group" role="group" aria-label="...">
 <a class="btn btn-sm btn-info" href="<?php echo base_url();?>umkm/admin/form_umkm/<?= $isi->ID ?>"><i class="glyphicon glyphicon-edit"></i> &nbsp;Edit</a>
 <a class="btn btn-primary btn-sm" href="<?php echo base_url('umkm/admin/detail_kelembagaan/'.$isi->ID);?>" ><i class="glyphicon glyphicon-map-marker"></i>&nbsp; Map</a>
	<a class="btn btn-sm btn-danger" href="<?php echo base_url();?>umkm/admin/del_umkm/<?= $isi->ID ?>">
<i class="glyphicon glyphicon-trash"></i> &nbsp;Hapus
</a></div>
	</td>
	<td>
	<div class="dropdown">
  <button class="btn btn-sm btn-success dropdown-toggle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
    TIME SERIES &nbsp;
    <span class="caret"></span>
  </button>
  <ul class="dropdown-menu" aria-labelledby="dropdownMenu1">
  <li role="separator" class="divider"></li>
    <li><a href="<?php echo base_url();?>umkm/admin/detail_klasifikasi/<?= $isi->ID ?>"><i class="glyphicon glyphicon-ok"></i>&nbsp; Klasifikasi</a></li>
    <li><a href="<?php echo base_url();?>umkm/admin/detail_produksi/<?= $isi->ID ?>"><i class="glyphicon glyphicon-ok"></i>&nbsp; Produksi</a></li>
    <li><a href="<?php echo base_url();?>umkm/admin/detail_pemasaran/<?= $isi->ID ?>"><i class="glyphicon glyphicon-ok"></i>&nbsp; Pemasaran</a></li>
    <li><a href="<?php echo base_url();?>umkm/admin/detail_tenaga_kerja/<?= $isi->ID ?>"><i class="glyphicon glyphicon-ok"></i>&nbsp; Tenaga Kerja</a></li>
    <li><a href="<?php echo base_url();?>umkm/admin/detail_fasilitas_pemerintah/<?= $isi->ID ?>"><i class="glyphicon glyphicon-ok"></i>&nbsp; Fasilitasi dari Pemerintah</a></li>   
  </ul>
</div>
    </td>
    <td>
     <a class="btn btn-sm btn-default" target="_blank" href="<?php echo base_url();?>umkm/admin/data_umkm_pdf/<?= $isi->ID ?>"><i class="glyphicon glyphicon-print"></i> &nbsp;PDF</a>
    </td>
	</tr>
	<?php endforeach ;?>
	
	
	
	
	</table>
	
	<span><strong>Record ( <?php echo $this->fungsi->pecah($total);?> ) </strong></span><i class="glyphicon glyphicon-arrow-right"></i>
	
	
	<?php 
$total_page = $total/$limit;
if ($total_page <= 1){
$total_page = '1';
}else{
$total_page = $total_page;
}
?>


<span>Halaman <?php echo $page?> dari <?php echo $total_page?></span>


