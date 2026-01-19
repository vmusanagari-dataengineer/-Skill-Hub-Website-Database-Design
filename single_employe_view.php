<?php 
	include("db.php");
		if(isset($_GET['view_emp']))
		{
		 	$customer_id_pass=$_GET['view_emp'];
		 	$fetch_pro=$con->prepare("select * from tbl_logins where customer_id='$customer_id_pass' and role='employee'");
			$fetch_pro->setFetchMode(PDO:: FETCH_ASSOC);
			$fetch_pro->execute();
			$row=$fetch_pro->fetch();
			if($fetch_pro->rowCount() > 0)
			{
			}else{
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
	<link href="https://cdn.jsdelivr.net/npm/remixicon@2.2.0/fonts/remixicon.css" rel="stylesheet">

	<style type="text/css">
		body{background: #ccc;}
	</style>
</head>
<body>
	<?php include("navbar.php"); ?>
	<div class="container-fluid shadow-lg" style="margin-top: 1%;background: #fff;width: 99%;padding: 50px;border-radius: 5px;border: 1px solid #ccc;margin-bottom:30px;min-height: 550px;">
		<?php 
				$fetch_count=$con->prepare("select count(CASE WHEN course_status = 'COMPLETED' THEN 1 else null end)as Completed,count(CASE WHEN course_status = 'PEDNING' THEN 1 else null end)as Pedning,count(*) as total from tbl_register_course where customer_id='".$row['customer_id']."' GROUP BY course_id");
				$fetch_count->setFetchMode(PDO:: FETCH_ASSOC);
				$fetch_count->execute();
				$row_my=$fetch_count->fetch();

				$fetch_crdit=$con->prepare("select SUM(credits_for_course) as total FROM `tbl_courses` where course_id in(SELECT course_id FROM `tbl_register_course` where customer_id='".$row['customer_id']."' and course_status='COMPLETED')");
				$fetch_crdit->setFetchMode(PDO:: FETCH_ASSOC);
				$fetch_crdit->execute();
				$row_credit=$fetch_crdit->fetch();
    			?>
		<center><h2 >Single View Details Below</h2></center>
		<br>
		<table class="table">
			<tr>
				<th>Emp. ID</th>
				<th>Emp. Name</th>
				<th>Username</th>
				<th>Password</th>
				<th>Email Id</th>
				<th>DOB</th>
				<th>Address</th>
			</tr>
			<tr>
				<td><?php echo $row['employee_id']; ?></td>
				<td><?php echo $row['employee_name']; ?></td>
				<td><?php echo $row['user_name']; ?></td>
				<td><?php echo $row['password']; ?></td>
				<td><?php echo $row['email_id']; ?></td>
				<td><?php echo $row['dob']; ?></td>
				<td><?php echo $row['address']; ?></td>
			</tr>
			<tr>
				<th colspan="2">No. of Course Registered</th>
				<th colspan="2">No. of Course Pending</th>
				<th colspan="2">No. of Course Completed</th>
				<th>Total Credits Earned</th>
			</tr>
			<tr>
				<td colspan="2"><?php echo $row_my['total']; ?></td>
				<td colspan="2"><?php echo $row_my['Pedning']; ?></td>
				<td colspan="2"><?php echo $row_my['Completed']; ?></td>
				<td><?php echo $row_credit['total']; ?></td>
			</tr>
		</table>


		<table id="myTable">
    <thead>
        <tr>
            <th>Course Name</th>
            <th>Credits</th>
            <th>Status</th>
            <th>Date of Registred</th>
            <th>feedback_given</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>	
    	<?php
    	$fetch_count=$con->prepare("select * from tbl_register_course where customer_id='".$row['customer_id']."'");
				$fetch_count->setFetchMode(PDO:: FETCH_ASSOC);
				$fetch_count->execute();
    	 while($row_my_two=$fetch_count->fetch()): ?>
    		<tr>
    			<?php 
    			$user_name=$con->prepare("select * from tbl_courses where course_id='".$row_my_two['course_id']."'");
				$user_name->setFetchMode(PDO:: FETCH_ASSOC);
				$user_name->execute();
				$row_user_name=$user_name->fetch();
    			?>
    			<td><?php echo $row_user_name['course_name']; ?></td>
    			<td><?php echo $row_user_name['credits_for_course']; ?></td>

    			<td><?php echo $row_my_two['date_of_registered']; ?></td>
    			<td><span class="badge <?php if($row_my_two['course_status'] =='PEDNING'){ echo"bg-danger"; }else{ echo"bg-success"; } ?>"><?php echo $row_my_two['course_status']; ?></td>
    			<td><?php echo $row_my_two['feedback_given']; ?></td>
    			<td><a href="register_course.php?edit_emp=<?php echo $row_my_two['register_id']; ?>" class="btn btn-primary"><i class="ri-edit-line" style="font-weight: bold;"></i> Edit</a></td>
    			 <?php if(isset($_COOKIE['role']) && ($_COOKIE['role'] == "admin"))
        		{ ?>
    			<td><a href="register_course.php?delete_emp=<?php echo $row_my_two['register_id']."&course_view=".$row_my_two['course_id']; ?>" class="btn btn-danger"><i class="ri-delete-bin-2-line" style="color:#fff;font-weight: bold;"></i> Delete</a></td> 
    			<?php } ?>
    		</tr>
      	<?php endwhile; ?>
    </tbody>
</table>
	</div>
</body>
</html>
<!-- datatable -->
        <link rel="stylesheet" href="//cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css" />
        <!-- datatable end -->
<script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>

        <script src="//cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
<script type="text/javascript">
  $(document).ready( function () {
    $('#myTable').DataTable();
} );
</script>
