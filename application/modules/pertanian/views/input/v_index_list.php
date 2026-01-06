<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');?>

<table id="mytable" class="table table-bordered table-hover" style="height:100%">
    <tr>
		 <th width="20">NO</th>
        <th>KETERANGAN</th> 
		<th>LUAS PANEN (Ha)</th> 
		<th>PROVITAS (Ku)</th>
		<th>PRODUKSI (Ton)</th>      
        <th colspan="2">AKSI</th>   
		
    </tr>
	<?php 
	$no=0;
	$nilai_produksi = 0;
	foreach($list as $isi) : $no++; 	
	?>
	<tr>
	<td><?= $no ?></td>
	<td><?= $isi->NAMA_KOMODITAS ?></td>
	<td>
	<?= number_format($isi->LUAS_PANEN,0,",",".") ?>
	</td>
	<td>
	<?= $isi->PROVITAS ?>
	</td>
	<td>
	<?= number_format($isi->PRODUKSI,0,",",".") ?>
	</td>	
	<td align="center">
	<div class="btn-group" role="group" aria-label="...">
	
 <a class="btn btn-sm btn-info" href="<?php echo base_url();?>pertanian/admin/form_input_komoditas/<?= $isi->ID ?>"><i class="glyphicon glyphicon-edit"></i> &nbsp;Edit</a>
	<a class="btn btn-sm btn-danger" href="<?php echo base_url();?>pertanian/admin/del_input_komoditas/<?= $isi->ID ?>">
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


<script>
// init bootpag
$('#page-selection2').bootpag({
page : <?php echo $page?>,
total: <?php echo $total_page ?>,
maxVisible: 5 
}).on("page", function(event, /* page number here */ num){
var n = num;
$(".page").html("Page " + num); 
get_input_list(n);
});


</script>