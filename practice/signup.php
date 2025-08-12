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
	
	/*$hash_formate = "$2y$07$";
	$salt = "mdabdurrahmantestingweb";
	$conC = $hash_formate . $salt;
	
	$pass = crypt($pass, $conC);*/
	
	$location = "Uploads/$name";
	
	$tmp_name = $imgData['tmp_name'];	
	$size = $imgData['size'];
	$sizeKB = floor($size/1000);
	
	if($sizeKB <= 500){
		//=====================================
		
		$sql = "INSERT INTO `user-data` (username, password, email, profile_img) VALUES ('$username', '$pass', '$email', '$name')";
		
		if(mysqli_query($connect, $sql)){
			
			if(!empty($tmp_name)){
				if(move_uploaded_file($tmp_name,$location)){
					echo "upload success!!<br>";
					
					header("location: index.php");
					
				}else{
					echo "faild";
				}	
			}else{
				echo "file not found";
			}
			
			
		}else{
			echo "Data not inserted";
		}
		
		//=====================================
	}else{
		echo "file too learg";
	}
	
	
}


?>

<form action="signup.php" method="post" enctype="multipart/form-data">
<input type="text" name="username" placeholder="Username"/><br><br>
<input type="email" name="email" placeholder="Email"/><br><br>
<input type="password" name="password" placeholder="Password"/><br><br>
<input type="file" name="file"/><br><br><br>
<input type="submit" name="submit" value="Sign up"/>
</form>
<br><br>
<a href="index.php" type="button">Log in</a>