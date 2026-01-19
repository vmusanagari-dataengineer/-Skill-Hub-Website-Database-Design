<?php ob_start(); ?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Skill hub</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
	<div class="container shadow-lg" style="margin-top: 9%;background: #fff;width: 39%;padding: 50px;border-radius: 5px;border: 1px solid #ccc;margin-bottom:30px;">
		<?php if(isset($_GET['client']))
		{ ?>
			<center><h2 style="color:#800080;">Skill hub Client Login</h2></center>
		<?php }else{ ?>
		<center><h2 >Skill hub Employee Login</h2></center>
	<?php } ?>
		<form method="post">
		<div class="mb-3">
		  <label class="form-label">User Name</label>
		  <input type="text" class="form-control" name="user_name" required>
		</div>
		<div class="mb-3">
		  <label class="form-label">Password</label>
		  <input type="Password" class="form-control" name="password" required>
		</div>
		<center><div class="mb-3"><input type="submit" name="login" class="btn btn-danger"></div></center>
		</form>
		<?php if(isset($_GET['client']))
		{ ?>
			<br>
		<br>
		Are you Employee ?<a href="index.php">Login As in Employee</a>
		<?php }else{ ?>
		<br>
		<br>
		Are you client ?<a href="index.php?client">Login As in client</a>
	<?php } ?>
	</div>
</body>
</html>
<?php
	if(isset($_POST['login']))
	{
		include("db.php");
		$user_name=$_POST['user_name'];
		$password=$_POST['password'];
		if(isset($_GET['customer']))
		{
			$query_check = "role in('customer')";
		}
		elseif(isset($_GET['employee']))
		{
			$query_check = "role in('employee')";
		}
		elseif(isset($_GET['client']))
		{
			$query_check = "role in('manager')";
		}else
		{
			$query_check = "role in('admin')";
			// $query_check = "role in('admin','employee')";
		}
		$userlogin=$con->prepare("select * from tbl_logins where user_name='$user_name' and password='$password' and $query_check");
		$userlogin->execute();
		$get_value = $userlogin->fetch();
		$row_check=$userlogin->rowCount();
		if($row_check==1){
			setcookie('user_name',$user_name,time()+60*60*7);
			setcookie('password',$password,time()+60*60*7);
			setcookie('customer_id',$get_value["customer_id"],time()+60*60*7);
			setcookie('role',$get_value["role"],time()+60*60*7);
			echo "<script>alert('Login successfully')</script>";
			if($get_value["role"] == "admin")
			{
				echo "<script>window.open('employee_home.php','_self')</script>";
			}
			if($get_value["role"] == "customer")
			{
				echo "<script>window.open('customer_home.php','_self')</script>";
			}
			if($get_value["role"] == "employee")
			{
				echo "<script>window.open('employee_home.php','_self')</script>";
			}
			if($get_value["role"] == "manager")
			{
				echo "<script>window.open('client_home.php','_self')</script>";
			}
		}
		else{
			echo "<script>alert('Username Password Incorrect. Please check aslo Role page Correct or not')</script>";
			echo "<script>window.open('index.php','_self')</script>";
		}
	}

?>