<center>
<?php
if(isset($_REQUEST['submit'])){
	$user = $_REQUEST['username'];
	$pass = $_REQUEST['password'];
	require 'includes/dbconnect.php';
	$sql = "SELECT * FROM role WHERE user ='$user' AND password='$pass'";
	$query = mysqli_query($connect, $sql);
	$count = mysqli_num_rows($query);
	if($count != 0){
		$row = mysqli_fetch_assoc($query);
		session_start();
		$_SESSION['islogin'] = 'yes';
		$_SESSION['role'] = $row['role'];
		header("location: home.php");
	}else{
		echo "password or username not matched.!";
	}
}

?>

<form method="get">
<input type="text" name="username" placeholder="username"><br>
<input type="password" name="password" placeholder="password"><br>
<input type="submit" name="submit" value="login">
</form>

</center>