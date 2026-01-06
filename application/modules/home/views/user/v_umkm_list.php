<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');?>

<table id="mytable" class="table table-bordered table-hover" style="height:100%">
    <tr>
		 <th width="20">NO</th>
		 
        <th>NAMA USAHA</th>      
        <th>ALAMAT</th>  
		
    </tr>
	<?php 
	$no=0;
	foreach($list as $isi) : $no++; ?>
	<tr>
	<td align="center"><?= $no ?></td>
	
	<td><?= $isi->nama_usaha ?> <strong>( <?= $isi->nama_pengusaha ?> )</strong></td>
	
	<td><?= $isi->alamat ?></td>
	</tr>
	<?php endforeach ;?>
	
	
	
	
	</table>
	
	<span><strong>Record ( <?php echo $this->fungsi->pecah($total);?> UMKM ) </strong></span><i class="glyphicon glyphicon-arrow-right"></i>
	
	
	<?php 
$total_page = $total/$limit;
if ($total_page <= 1)
{
$total_page = '1';
}else{
$total_page = $total_page;
}
?>


<span>Halaman <?php echo $page?> dari <?php echo $total_page?></span>


<div id="page-selection2" align="center" class="pagination pull-right"></div>

<script>
// init bootpag
$('#page-selection2').bootpag({
page : <?php echo $page?>,
total: <?php echo $total_page ?>,
maxVisible: 20 
}).on("page", function(event, /* page number here */ num){

var n = num;

//$("#content").html("Insert content"); // some ajax content loading...
$(".page").html("Page " + num); 
get_umkm_list(n);
});
</script>


