<h1>Delete</h1>

<?php
	$connect = mysqli_connect("localhost","abdur","000000","abduruser");
	if(!$connect){
		die("Error ".mysqli_error());
	}
	$id = $_REQUEST['id'];
	$img = $_REQUEST['img_url'];
	
	$sql = "DELETE FROM `user-data` WHERE id = $id";
	
	if(mysqli_query($connect, $sql)){
		unlink("Uploads/$img");
		header("location: all-user.php?result=delete sucess");
		
		
	}else{
		header("location: all-user.php?result=delete filed");
	}


?>
