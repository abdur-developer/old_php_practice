<h1>Logoin</h1>

<?php

if(isset($_REQUEST['submit'])){
	$isHas = false;
	
	$connect = mysqli_connect("localhost","abdur","000000","abduruser");
	if(!$connect){
		die("Error ".mysqli_error());
	}
	$username = $_REQUEST['username'];
	$password = $_REQUEST['password'];
	
	$sql = "SELECT * FROM `user-data` WHERE `username` LIKE '$username'";
	$query = mysqli_query($connect, $sql);
	$img_url ="";
	
	while($row = mysqli_fetch_assoc($query)){
		if($row['username'] == $username){
			$isHas = true;
		}else{
			$isHas = false;
		}
		$img_url = $row['profile_img'];
		
		if($row['password'] == $password){
			$isHas = true;
		}else{
			$isHas = false;
		}
	}
	if($isHas){
		header("location: profile.php?img=$img_url");
	}else{
		echo "Please enter right value...";
	}
	
	
}


?>

<form action="index.php" method="post">
<input type="text" name="username" placeholder="Username"/><br><br>
<input type="password" name="password" placeholder="Password"/><br><br><br>
<input type="submit" name="submit" value="Log In"/>
</form>
<br><br>
<a href="signup.php" type="button"> Sign up</a><br><br><br>
<a href="all-user.php" type="button"> All user</a>