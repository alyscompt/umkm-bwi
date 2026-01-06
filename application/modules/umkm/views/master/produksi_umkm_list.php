<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');?>

<table id="mytable" class="table table-bordered table-hover" style="height:100%">
    <tr>
		 <th width="20">NO</th>
        <th>KELOMPOK KBLI</th>
		<th>KELOMPOK PRODUK</th>   
        <th>JENIS PRODUKSI</th>       
        <th>TAHUN</th>      
        <th  width="180">AKSI</th>   
		
    </tr>
	<?php 
	$no=0;
	foreach($list as $isi) : $no++; ?>
	<tr>
	<td align="center"><?= $no ?></td>
	<td align="left"><?= $isi->JNS_KBLI ?></td>
	<td align="left"><strong><?= $isi->KLPK_PRODUK_SATU ?></strong></td>
    <td align="left"><?= $isi->JNS_PRODUK_SATU ?></td>
     <td align="center"><?= $isi->TAHUN ?></td>
	<td align="center">
	<div class="btn-group" role="group" aria-label="...">
 <a class="btn btn-sm btn-info" href="<?php echo base_url();?>umkm/admin/form_umkm_produksi/<?= $isi->KD_LEMBAGA ?>/<?= $isi->ID ?>"><i class="glyphicon glyphicon-edit"></i> &nbsp;Edit</a>
	<a class="btn btn-sm btn-danger" href="<?php echo base_url();?>umkm/admin/delete_umkm_produksi/<?= $isi->KD_LEMBAGA ?>/<?= $isi->ID ?>">
<i class="glyphicon glyphicon-trash"></i> &nbsp;Hapus
</a></div>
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


