<?php include("db.php");
		 
		if(isset($_GET['edit_emp']))
		{
		 	$customer_id=$_GET['edit_emp'];
		 	$fetch_cat_name=$con->prepare("select * from tbl_logins where customer_id='$customer_id'");
			$fetch_cat_name->setFetchMode(PDO:: FETCH_ASSOC);
			$fetch_cat_name->execute();
			$row=$fetch_cat_name->fetch();
		}
		if(isset($_GET['delete_emp']))
		{
		 	$customer_id=$_GET['delete_emp'];
			$delete_cat=$con->prepare("delete from tbl_logins where customer_id='$customer_id'");
			if($delete_cat->execute())
			{
				echo "<script>alert('Employee deleted successfully!!!')</script>";
				
				echo "<script>window.open('view_employee.php','_self')</script>";
			}
		}

			?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Skill hub</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
	<style type="text/css">
		body{background: #ccc;}
	</style>
</head>
<body>
	<?php include("navbar.php"); ?>
	<div class="container-fluid shadow-lg" style="margin-top: 1%;background: #fff;width: 99%;padding: 50px;border-radius: 5px;border: 1px solid #ccc;margin-bottom:30px;min-height: 550px;">
		<center><h2 ><?php if(!empty($row)){ echo"Edit"; }else{echo"Add"; } ?> Employee Here </h2></center>
		<br>
		<form method="post" enctype="multipart/form-data">
			<input type="hidden" name="customer_id_hidden" <?php if(!empty($row)){ echo"value='".$row['customer_id']."'"; }else{ echo"value='0'"; } ?>>
			
		<div class="row">
			<div class="col-md-6">
				<div class="mb-3">
				  <label  class="form-label">Employee ID</label>
				  <input type="text" class="form-control" name="employee_id" required <?php if(!empty($row)){ echo"value='".$row['employee_id']."'"; }else{ echo"value='EMP - ".rand(1000,9999)."'"; } ?> readonly>
				</div>
			</div>
			<div class="col-md-6">
				<div class="mb-3">
				  <label  class="form-label">Employee Name</label>
				  <input type="text" class="form-control" name="employee_name" required <?php if(!empty($row)){ echo"value='".$row['employee_name']."'"; } ?>>
				</div>
			</div>
			<div class="col-md-6">
				<div class="mb-3">
				  <label  class="form-label">User Name</label>
				  <input type="text" class="form-control" name="user_name" required <?php if(!empty($row)){ echo"value='".$row['user_name']."'"; } ?>>
				</div>
			</div>
			<div class="col-md-6">
				<div class="mb-3">
				  <label  class="form-label">Email Id</label>
				  <input type="text" class="form-control" name="email_id" required <?php if(!empty($row)){ echo"value='".$row['email_id']."'"; } ?>>
				</div>
			</div>
			<div class="col-md-6">
				<div class="mb-3">
				  <label  class="form-label">DOB</label>
				  <input type="date" class="form-control" name="dob" required <?php if(!empty($row)){ echo"value='".$row['dob']."'"; } ?>>
				</div>
			</div>
			<div class="col-md-6">
				<div class="mb-3">
				  <label  class="form-label">Address</label>
				  <input type="text" class="form-control" name="address" required <?php if(!empty($row)){ echo"value='".$row['address']."'"; } ?>>
				</div>
			</div>
			<div class="col-md-6">
				<div class="mb-3">
				  <label  class="form-label">Password</label>
				  <input type="text" class="form-control" name="password" required <?php if(!empty($row)){ echo"value='".$row['password']."'"; } ?>>
				</div>
			</div>
			<div class="col-md-6">
				<label  class="form-label">Role</label>
				<br>
				<!-- <div class="form-check form-check-inline">
				  <input class="form-check-input" type="radio" name="role" id="inlineRadio1" value="manager" required <?php if(!empty($row) && $row['role'] == 'manager'){ echo"checked"; } ?>>
				  <label class="form-check-label" for="inlineRadio1">Manager</label>
				</div> -->
				<div class="form-check form-check-inline">
				  <input class="form-check-input" type="radio" name="role" id="inlineRadio2" value="employee" required <?php if(!empty($row) && $row['role'] == 'employee'){ echo"checked"; } ?> checked>
				  <label class="form-check-label" for="inlineRadio2">Employee</label>
				</div>
			</div>
			<div class="col-md-12 mt-4">
				<center><div class="mb-3"><input type="submit" name="add_employee" class="btn btn-danger"></div></center>
			</div>
		</div>
		</form>
	</div>
</body>
</html>
<?php
	if(isset($_POST['add_employee']))
	{
		include("db.php");
		
		$customer_id_hidden=$_POST['customer_id_hidden'];

		$employee_id=$_POST['employee_id'];
		$employee_name=$_POST['employee_name'];
		$user_name=$_POST['user_name'];
		$password=$_POST['password'];
		$role=$_POST['role'];
		$email_id=$_POST['email_id'];
		$dob=$_POST['dob'];
		$address=$_POST['address'];
		$fetch_cat=$con->prepare("select * from tbl_logins where email_id ='$email_id'");
		$fetch_cat->execute();
		$row_check=$fetch_cat->rowCount();
		if($row_check > 0 && $customer_id_hidden == 0){
			echo "<script>alert('Email id Already Exist')</script>";

		}else{
		if($customer_id_hidden > 0)
		{
			$add_cat=$con->prepare("update tbl_logins set employee_id='$employee_id',employee_name='$employee_name',user_name='$user_name',password='$password',role='$role',email_id='$email_id',dob='$dob',address='$address' where customer_id='$customer_id_hidden'");
			
			if($add_cat->execute())
			{
				echo "<script>alert('Employee Updated successfully')</script>";
			}
			else
			{
				echo "<script>alert('Employee Not Updated successfully')</script>";
			}

		}else{
			$add_cat=$con->prepare("insert into tbl_logins
			(employee_id,employee_name,user_name,password,role,email_id,dob,address)
			values
			('$employee_id','$employee_name','$user_name','$password','$role','$email_id','$dob','$address')");
			
			if($add_cat->execute())
			{
				echo "<script>alert('Employee Added successfully')</script>";
			}
			else
			{
				echo "<script>alert('Employee Not Added successfully')</script>";
			}
		}
	}
		echo "<script>window.open('view_employee.php','_self')</script>";
	}
?>