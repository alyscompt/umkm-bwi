<?php defined('BASEPATH') OR exit('No direct script access allowed');?>

<div class="row">
        <div class="col-md-12">
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Komoditas Data Pertanian</h3>
            </div>          
            <div class="content">
				
<?php echo form_open('pertanian/admin/form_input_komoditas/'.$input_id->ID, 'class="form-horizontal"  name="" data-pjax') ?>

<table width="100%" border="0" style="vertical-align:top">

<tr>
    <td width="250">KOMODITAS</td>
    <td width="50">:</td>
    <td><input class="form-control" id="" disabled="disabled" name=""  type="text" value="<?php echo set_value('NAMA_KOMODITAS', !empty($input_id->NAMA_KOMODITAS) ? $input_id->NAMA_KOMODITAS : '');?>" /></td>
  </tr>
<tr>
    <td width="250">LUAS PANEN (Ha)</td>
    <td width="50">:</td>
    <td>
	<?php echo form_input('LUAS_PANEN',isset($input_id->LUAS_PANEN) ?  number_format($input_id->LUAS_PANEN, 0) : '0','class="form-control" onkeyup="formatNumber(this);" onchange="formatNumber(this);"')?></td>
  </tr>
  <tr>
    <td width="250">PROVITAS</td>
    <td width="50">:</td>
    <td><input class="form-control" id="PROVITAS" name="PROVITAS"  type="text" value="<?php echo set_value('PROVITAS', !empty($input_id->PROVITAS) ? $input_id->PROVITAS : '');?>" /></td>
  </tr>
<tr>
    <td width="250">PRODUKSI (Ton)</td>
    <td width="50">:</td>
     <td>
	<?php echo form_input('PRODUKSI',isset($input_id->PRODUKSI) ?  number_format($input_id->PRODUKSI, 0) : '0','class="form-control" onkeyup="formatNumber(this);" onchange="formatNumber(this);"')?></td>    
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


</form>

</div></div></div></div>

