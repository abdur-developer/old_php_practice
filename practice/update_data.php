<h1>update_data.php</h1>

<?php
if(isset($_REQUEST['id'])){
	$id = $_REQUEST['id'];
	$username = $_REQUEST['username'];
	$email = $_REQUEST['email'];
	$password = $_REQUEST['password'];
	
	
	$connect = mysqli_connect("localhost","abdur","000000","abduruser");
	if(!$connect){
	die("Error ".mysqli_error());
	}
	
	$sql = "UPDATE `user-data` SET username = '$username', password = '$password', email = '$email' WHERE id = $id";
	$query = mysqli_query($connect, $sql);
	
	if($query){
		header("location: all-user.php?result=updated");
	}
}

?>
