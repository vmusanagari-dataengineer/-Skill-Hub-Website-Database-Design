<?php 
	include("db.php");
		
		$fetch_pro=$con->prepare("select * from tbl_logins where role in('employee') ORDER BY `tbl_logins`.`customer_id` DESC");
		
		$fetch_pro->setFetchMode(PDO:: FETCH_ASSOC);
		 
		$fetch_pro->execute();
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
		<center><h2 >View All Employee Here </h2></center>
		<br>
		<table id="myTable">
    <thead>
        <tr>
            <th>EMP ID</th>
            <th>Employee Name</th>
            <th>Username</th>
            <th>Password</th>
            <th>Email Id</th>
            <th>DOB</th>
            <th>Address</th>
            <th>Edit</th>
            <th>Delete</th>
            <th>View</th>
        </tr>
    </thead>
    <tbody>	
    	<?php while($row=$fetch_pro->fetch()): ?>
    		<tr>
    			
    			<td><?php echo $row['employee_id']; ?></td>
    			<td><?php echo $row['employee_name']; ?></td>
    			<td><?php echo $row['user_name']; ?></td>
    			<td><?php echo $row['password']; ?></td>
    			<td><?php echo $row['email_id']; ?></td>
    			<td><?php echo $row['dob']; ?></td>
    			<td><?php echo $row['address']; ?></td>
    			<td><a href="add_employee.php?edit_emp=<?php echo $row['customer_id']; ?>" class="btn btn-primary"><i class="ri-edit-line" style="font-weight: bold;"></i> Edit</a></td>
    			<td><a href="add_employee.php?delete_emp=<?php echo $row['customer_id']; ?>" class="btn btn-danger"><i class="ri-delete-bin-2-line" style="color:#fff;font-weight: bold;"></i> Delete</a></td> 
    			<td><a href="single_employe_view.php?view_emp=<?php echo $row['customer_id']; ?>" class="btn btn-success"><i class="ri-eye-line" style="color:#fff;font-weight: bold;"></i> View</a></td>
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
