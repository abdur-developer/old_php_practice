<h1>delete.php</h1>
<?php
	$connect = mysqli_connect("localhost","abdur","000000","abduruser");
	if(!$connect){
		die("Error ".mysqli_error());
	}
	$id = $_REQUEST['id'];
	$sql = "DELETE FROM `user-data` WHERE id = $id";
	
	$fatch = mysqli_query($connect, $sql);

	if($fatch){
		header("location: index.php?result=deleted");
	}else{
		header("location: index.php?result=deleted failed");
	}


?>