<h1>Sign up</h1>

<?php

if(isset($_REQUEST['submit'])){
	
	$connect = mysqli_connect("localhost","abdur","000000","abduruser");
	if(!$connect){
		die("Error ".mysqli_error());
	}
	$username = $_REQUEST['username'];
	$pass = $_REQUEST['password'];
	$email = $_REQUEST['email'];
	$imgData = $_FILES['file'];
	$name = $imgData['name'];
	
	$location = "Uploads/$name";
	
	$tmp_name = $imgData['tmp_name'];	
	$size = $imgData['size'];
	$sizeKB = floor($size/1000);
	

		
	$sql = "INSERT INTO `user-data` (username, password, email, profile_img) VALUES ('$username', '$pass', '$email', '$name')";
	
	if(mysqli_query($connect, $sql)){
		
		if(!empty($tmp_name)){
			if(move_uploaded_file($tmp_name,$location)){
				echo "upload success!!<br>";
				
				header("location: all-user.php");
				
			}else{
				echo "faild";
			}	
		}else{
			echo "file not found";
		}
		
		
	}else{
		echo "Data not inserted";
	}

	
}


?>