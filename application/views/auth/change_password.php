<div class="panel panel-default">
  <!-- Default panel contents -->
  <div class="panel-heading">Ubah Password</div>
  <div class="panel-body">
  
  <?php if($message) { ?> 
          <div class="alert alert-error">
  <button type="button" class="close" data-dismiss="alert">&times;</button>
  <?php echo($message) ?>
</div>
<?php } ?>
<?php echo form_open("auth/change_password");?>

      <p>Password Lama:<br />
      <?php echo form_input($old_password,'','class="form-control"');?>
      </p>

      <p>Password Baru (minimal <?php echo $min_password_length;?> characters):<br />
      <?php echo form_input($new_password,'','class="form-control"');?>
      </p>

      <p>Konfirmasi Password (Ulangi):<br />
      <?php echo form_input($new_password_confirm,'','class="form-control"');?>
      </p>

      <?php echo form_input($user_id);?>
      <p><?php echo form_submit('submit', 'Change','class="btn btn-primary"');?></p>

<?php echo form_close();?>

  </div></div>


