<?php include("db.php");
		 $customer_id = 0;
		if(!empty($_COOKIE['customer_id'])){ $customer_id =  $_COOKIE['customer_id']; }

		// select employee
			$select_emp=$con->prepare("select * from tbl_logins where role='employee'");
			$select_emp->setFetchMode(PDO:: FETCH_ASSOC);
			$select_emp->execute();
			// $employee_rows=$select_emp->fetch();
		 // select employee end
		 // select course
			$select_course=$con->prepare("select * from tbl_courses where customer_id='$customer_id'");
			$select_course->setFetchMode(PDO:: FETCH_ASSOC);
			$select_course->execute();
			// $course_rows=$select_course->fetch();
		 // select course end


		if(isset($_GET['edit_emp']))
		{
		 	$register_id=$_GET['edit_emp'];
		 	$fetch_cat_name=$con->prepare("select * from tbl_register_course where register_id='$register_id'");
			$fetch_cat_name->setFetchMode(PDO:: FETCH_ASSOC);
			$fetch_cat_name->execute();
			$row=$fetch_cat_name->fetch();
		}
		if(isset($_GET['delete_emp']) && isset($_GET['course_view']))
		{
		 	$register_id=$_GET['delete_emp'];
		 	$course_view=$_GET['course_view'];
			$delete_cat=$con->prepare("delete from tbl_register_course where register_id='$register_id'");
			if($delete_cat->execute())
			{
				echo "<script>alert('Course Registered deleted successfully!!!')</script>";
				
				echo "<script>window.open('single_view_registered_course.php?view_course=$course_view','_self')</script>";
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
		<center><h2 ><?php if(!empty($row)){ echo"Edit"; }else{echo"Add"; } ?> Register Course Here </h2></center>
		<br>
		<form method="post" enctype="multipart/form-data">
			<input type="hidden" name="register_id_hidden" <?php if(!empty($row)){ echo"value='".$row['register_id']."'"; }else{ echo"value='0'"; } ?>>
			
		<div class="row">
			<div class="col-md-6">
				<div class="mb-3">
				  <label  class="form-label">Select Course Name</label>
				  <select name="course_id" required class="form-control">
				  	<option value="">Select</option>
				  	<?php while($row_course=$select_course->fetch()): ?>
				  		<option value="<?php echo $row_course['course_id']; ?>" <?php if(!empty($row) && $row['course_id'] == $row_course['course_id']){ echo"selected"; } ?>><?php echo $row_course['course_name']; ?></option>
				  	<?php endwhile; ?>
				  </select>
				</div>
			</div>
			<div class="col-md-6">
				<div class="mb-3">
				  <label  class="form-label">Select Employee Name</label>
				  <select name="customer_id_form" required class="form-control">
				  	<option value="">Select</option>
				  	<?php while($row_emp=$select_emp->fetch()): ?>
				  		<option value="<?php echo $row_emp['customer_id']; ?>" <?php if(!empty($row) && $row['customer_id'] == $row_emp['customer_id']){ echo"selected"; } ?>><?php echo $row_emp['employee_id']." - ".$row_emp['user_name']; ?></option>
				  	<?php endwhile; ?>
				  </select>
				</div>
			</div>
			<div class="col-md-6">
				<div class="mb-3">
				  <label  class="form-label">Date of Registered</label>
				  <input type="date" class="form-control" name="date_of_registered" required <?php if(!empty($row)){ echo"value='".$row['date_of_registered']."'"; }?> >
				</div>
			</div>
			<div class="col-md-6">
				<label  class="form-label">Course Status</label>
				<br>
				<div class="form-check form-check-inline">
				  <input class="form-check-input" type="radio" name="course_status" id="inlineRadio1" value="PEDNING" required <?php if(!empty($row) && $row['course_status'] == 'PEDNING'){ echo"checked"; } ?>>
				  <label class="form-check-label" for="inlineRadio1">PEDNING</label>
				</div>
				<div class="form-check form-check-inline">
				  <input class="form-check-input" type="radio" name="course_status" id="inlineRadio2" value="COMPLETED" required <?php if(!empty($row) && $row['course_status'] == 'COMPLETED'){ echo"checked"; } ?>>
				  <label class="form-check-label" for="inlineRadio2">COMPLETED</label>
				</div>
			</div>
			<div class="col-md-12">
				<div class="mb-3">
				  <label  class="form-label">Course Feedback</label>
				  <textarea class="form-control" rows="4" name="feedback_given" required><?php if(!empty($row)){ echo $row['feedback_given']; } ?></textarea>
				</div>
			</div>
			<div class="col-md-12 mt-4">
				<center><div class="mb-3"><input type="submit" name="add_register_course" class="btn btn-danger"></div></center>
			</div>
		</div>
		</form>
	</div>
</body>
</html>
<?php
	if(isset($_POST['add_register_course']))
	{
		include("db.php");
		
		$register_id_hidden=$_POST['register_id_hidden'];

		$course_id=$_POST['course_id'];
		$date_of_registered=$_POST['date_of_registered'];
		$course_status=$_POST['course_status'];
		$feedback_given=$_POST['feedback_given'];
		$customer_id_form=$_POST['customer_id_form'];
		$fetch_cat=$con->prepare("select * from tbl_register_course where course_id ='$course_id' and customer_id ='$customer_id_form'");
		$fetch_cat->execute();
		$row_check=$fetch_cat->rowCount();
		if($row_check > 0 && $register_id_hidden == 0){
			echo "<script>alert('This Course already Register This employee please check course name and employee name')</script>";

		}else{
		if($register_id_hidden > 0)
		{
			$add_cat=$con->prepare("update tbl_register_course set course_id='$course_id',date_of_registered='$date_of_registered',course_status='$course_status',feedback_given='$feedback_given' where register_id='$register_id_hidden'");
			
			if($add_cat->execute())
			{
				echo "<script>alert('Registered Course Updated successfully')</script>";
			}
			else
			{
				echo "<script>alert('Registered Course Not Updated successfully')</script>";
			}

		}else{
			$add_cat=$con->prepare("insert into tbl_register_course
			(course_id,date_of_registered,course_status,feedback_given,customer_id)
			values
			('$course_id','$date_of_registered','$course_status','$feedback_given','$customer_id_form')");
			
			if($add_cat->execute())
			{
				echo "<script>alert('Registered Course Added successfully')</script>";
			}
			else
			{
				echo "<script>alert('Registered Course Not Added successfully')</script>";
			}
		}
	}
		echo "<script>window.open('single_view_registered_course.php?view_course=$course_id','_self')</script>";
	}
?>