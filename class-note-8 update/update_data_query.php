<h1>update_data_query.php</h1>

<?php


if(isset($_REQUEST['username'])){

	$username = $_REQUEST['username'];
	$email = $_REQUEST['email'];
	$password = $_REQUEST['password'];
	$id = $_REQUEST['hidden'];
	
	$connect = mysqli_connect("localhost","abdur","000000","abduruser");
	if(!$connect){
		die("Error ".mysqli_error());
	}
	
	$sql = "UPDATE `user-data` SET username = '$username', password = '$password', email = '$email' WHERE id = $id";
	$fatch = mysqli_query($connect, $sql);
	
	if($fatch){
		header("location: index.php?result=updated");
	}else{
		header("location: index.php?result=update failed");
	}
	
}









?>