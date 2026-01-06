<div class="panel panel-default">
  <!-- Default panel contents -->
  <div class="panel-heading">Create User</div>
  <div class="panel-body">


<form action="<?php echo base_url('auth/create_user') ?>" method="post" accept-charset="utf-8" class="well">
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
            <?php echo form_dropdown('unit',$units,'','id="unit" class="form-control"');?>
      </p>
	  <p>
	   Team : <br />
	  <?php echo form_dropdown('team',$team_list,'','id="team" class="form-control"');?>
	  </p>
      <p>
            Email: <br />
            <?php echo form_input($email);?>
      </p>

      <p>
            Phone: <br />
            <?php echo form_input($phone);?>
      </p>

      <p>
            Password: <br />
            <?php echo form_input($password);?>
      </p>

      <p>
            Confirm Password: <br />
            <?php echo form_input($password_confirm);?>
      </p>


      <p><button class="btn btn-primary" data-loading-text="Please wait..."><i class=""></i>Create</button></p>

<?php echo form_close();?>

</div></div>