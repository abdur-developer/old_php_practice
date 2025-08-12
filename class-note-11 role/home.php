<?php
echo $_SERVER['HTTP_REFERER'];
echo '<br><br><br>';
session_start();
if(!isset($_SESSION['islogin'])){
	header("location: index.php");
	die();
}
$role = $_SESSION['role'];
if($role == '1'){
	echo 'admin';
}else{
	echo 'user';
}











?>


<h1>Home</h1>

<br>
<br>
<br>
<br><a href="logout.php">Log out</a>