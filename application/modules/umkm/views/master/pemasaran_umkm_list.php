<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');?>

<table id="mytable" class="table table-bordered table-hover" style="height:100%">
    <tr>
		 <th width="20">NO</th>
        <th>KELOMPOK PRODUK</th>
		<th>JENIS PRODUK</th>   
        <th>AREA PEMASARAN</th>       
        <th>TAHUN</th>      
        <th  width="180">AKSI</th>   
		
    </tr>
	<?php 
	$no=0;
	foreach($list as $isi) : $no++; ?>
	<tr>
	<td align="center"><?= $no ?></td>
	<td align="left"><?= $isi->Kelompok_Produk ?></td>
	<td align="left"><strong><?= $isi->Jenis_Produk ?></strong></td>
    <td align="left"><?= $isi->Area_Pemasaran ?></td>
     <td align="center"><?= $isi->TAHUN ?></td>
	<td align="center">
	<div class="btn-group" role="group" aria-label="...">
 <a class="btn btn-sm btn-info" href="<?php echo base_url();?>umkm/admin/form_umkm_pemasaran/<?= $isi->KD_LEMBAGA ?>/<?= $isi->ID ?>"><i class="glyphicon glyphicon-edit"></i> &nbsp;Edit</a>
	<a class="btn btn-sm btn-danger" href="<?php echo base_url();?>umkm/admin/delete_umkm_pemasaran/<?= $isi->KD_LEMBAGA ?>/<?= $isi->ID ?>">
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


