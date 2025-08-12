<h1>home.php</h1>
<?php

session_start();//session ব্যাবহার করলে এই ম্যাথডটি অবশ্যই লিখতে হবে...

if(isset($_COOKIE['user'])){
	echo "Cookie = {$_COOKIE['user']}<br>";
}else{
	echo "cookie not found<br>";
}

//====================================================================
if(isset($_SESSION['time'])){
	$less_time = time() - $_SESSION['time'];
	if($less_time > 10){
		session_destroy();
	} 
}



//====================================================================

if(isset($_SESSION['user'])){
	echo "Session = {$_SESSION['user']}";
}else{
	echo "Session not found";
}

?>

<button><a href="index.php?q=out">log out</a></button>