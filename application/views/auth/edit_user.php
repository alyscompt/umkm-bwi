


<div class="panel panel-default">
  <!-- Default panel contents -->
  <div class="panel-heading">Edit User</div>
  <div class="panel-body">
  <p>Please enter the users information below.</p>
<?php if($message) { ?> 
          <div class="alert alert-error">
  <button type="button" class="close" data-dismiss="alert">&times;</button>
  <?php echo($message) ?>
</div>
<?php } ?>
<form action="<?php echo base_url().uri_string(); ?>" method="post" accept-charset="utf-8" class="well">
      <p>
            Username: <br />
            <?php echo form_input($username);?>
      </p>

      <p>
            First Name: <br />
            <?php echo form_input($first_name);?>
      </p>

      <p>
            Last Name: <br />
            <?php echo form_input($last_name);?>
      </p>

      <p>
            Company Name: <br />
            <?php echo form_input($company);?>
      </p>
      <p>
            Unit: <br />
            <?php echo form_dropdown('unit',$units,$user->unit,'class="form-control"');?>
      </p>
	  <p>
	   Team : <br />
	  <?php echo form_dropdown('team',$team_list,$user->team,'id="team" class="form-control"');?>
	  </p>
      <p>
            Phone: <br />
            <?php echo form_input($phone);?>
      </p>

      <p>
            Password: (if changing password)<br />
            <?php echo form_input($password);?>
      </p>

      <p>
            Confirm Password: (if changing password)<br />
            <?php echo form_input($password_confirm);?>
      </p>

	 <h3>Member of groups</h3>
	<?php foreach ($groups as $group):?>
	<label class="checkbox">
	<?php
		$gID=$group['id'];
		$checked = null;
		$item = null;
		foreach($currentGroups as $grp) {
			if ($gID == $grp->id) {
				$checked= ' checked="checked"';
			break;
			}
		}
	?>
	<input type="checkbox" name="groups[]" value="<?php echo $group['id'];?>"<?php echo $checked;?>>
	<?php echo $group['name'];?>
	</label>
	<?php endforeach?>

      <?php echo form_hidden('id', $user->id);?>
      <?php echo form_hidden($csrf); ?>

      <p><?php echo form_submit('submit', 'Save User','class="btn btn-primary"');?></p>

<?php echo form_close();?>
</div> </div> 
<?php //echo 
$user->unit;?>

