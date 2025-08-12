<h1>home.php</h1>
<?php

$user = $_REQUEST['username'];
$pass = $_REQUEST['password'];
echo $pass;

$countPass = strlen($pass);
if($countPass >= 5 && $countPass <= 10){
	
	$hash_formate = "$2y$07$";//blowfish - 07 time
	$salt = "mdabdurrahmantestingweb";
	$conC = $hash_formate . $salt;
	
	echo $pass."<br>";
	echo crypt($pass, $conC);
	
}else{
	if($countPass <= 5){
		printData("Password too sort",$pass);
	}else{
		printData("Password too long",$pass);
	}
}
function printData($xx,$yy){
	header("location: index.php?error=$xx&pass=$yy");
}

?>