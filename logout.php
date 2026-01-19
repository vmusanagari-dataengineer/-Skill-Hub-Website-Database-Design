<?php
	setcookie('user_name',"",time()-1);
	setcookie('password',"",time()-1);
	setcookie('customer_id',"",time()-1);
	echo "<script>window.open('index.php','_self')</script>";	
?>