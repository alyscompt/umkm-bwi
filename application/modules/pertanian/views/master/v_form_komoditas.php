<?php defined('BASEPATH') OR exit('No direct script access allowed');?>

<div class="row">
        <div class="col-md-12">
        
         <div class="panel panel-default">
  <div class="panel-heading">Form Master Data Komoditas</div>
  <div class="panel-body">
        
      
				
<?php echo form_open('pertanian/admin/form_komoditas/'.$komoditas_id->ID, 'class="form-horizontal"  name="" data-pjax') ?>

<table width="100%" border="0" style="vertical-align:top">

<tr>
    <td width="100">Keterangan</td>
    <td width="50">:</td>
    <td><input class="form-control" id="KET" name="KET"  type="text" value="<?php echo set_value('KET', !empty($komoditas_id->KET) ? $komoditas_id->KET : '');?>" /></td>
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

