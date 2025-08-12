<h1>index.php</h1>

<form action="home.php" method="get">
	<input type="text" name="username" placeholder="Username"/><br>
	<input type="password" name="password" placeholder="Password"/><br>
	<input type="submit"/>
</form>
<?php


if(isset($_REQUEST['error'])&&isset($_REQUEST['pass'])){
	$error = $_REQUEST['error'];
	$pass = $_REQUEST['pass'];
	
	echo "Error : $error<br>";
	echo "Password : $pass";
}
 ?>