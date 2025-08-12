<h1>home.php</h1>
<?php

//$user = $_POST['user'];
$user = $_GET['username'];
$pass = $_GET['password'];

//$_REQUEST method রিসিভ করে post/get উভয় মেথড থেকে
//$_GET method রিসিভ করে শুধু get মেথড থেকে
//$_POST method রিসিভ করে শুধু post মেথড থেকে


echo "Username : ".$user."<br>";
echo "Password : ".$pass;


echo "<br><br>Password = <a href='https://www.google.com' target='_blank'>{$_REQUEST['password']}</a>";

if($user == "google"){
	
	header("location: https://www.google.com");
	
}else if($user == "profile"){
	
	header("location: profile.php?user=$user&password=$pass");
	
}

?>