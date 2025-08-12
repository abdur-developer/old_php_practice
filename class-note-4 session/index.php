<h5>index.php</h5>

<?php 

session_start();//session ব্যাবহার করলে এই ম্যাথডটি অবশ্যই লিখতে হবে...

if(isset($_REQUEST['q'])){
	session_destroy();
}
//==========================================================
if(isset($_REQUEST['submit'])){
	$value = $_REQUEST['value'];
	setcookie("user",$value,time()+20);//20 sec
	$_SESSION['user'] = $value;
	$_SESSION['time'] = time();
}

//============================================================
?>
<form action="index.php" method="get">
<center>
<input type="text" name="value" placeholder="value"><br><br>
<input type="submit" name="submit" value="add"><br>
</center>
</form>

<button><a href="home.php">Home</a></button>