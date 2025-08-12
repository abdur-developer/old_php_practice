<h1>index.php</h1>

<?php

if(isset($_GET['submit'])){
	$username = $_GET['username'];
	$email = $_GET['email'];
	$password = $_GET['password'];
	if($username & $email & $password){
	
		$connect = mysqli_connect("localhost","abdur","000000","abduruser");
		if(!$connect){
			die("Error ".mysqli_error());
		}
		
		$sql = "INSERT INTO `user-data` (username, password, email) ";
		$sql .= "VALUES ( '$username', '$password', '$email')";
		
		$insert = mysqli_query($connect, $sql);
		
		if($insert){
			echo "inserted";
		}else{
			die("Error : ".mysqli_error());
		}
		
		
		echo "<br><br><br>";
	}else{
		echo "enter any value...";
	}
}



?>

<form action="index.php" method="get">
<input type="text" name="username" placeholder="Username"/><br>
<input type="email" name="email" placeholder="email"/><br>
<input type="password" name="password" placeholder="Password"/><br>
<input type="submit" name="submit"/>
</form>