<h1>profile.php</h1>
<pre>
<?php
/*
$user = $_REQUEST['user'];
$pass = $_REQUEST['password'];

echo "Username : ".$user."<br>Password : ".$pass."<br>";*/

/*
$imgData = $_FILES['file'];

var_dump($imgData);
$name = $imgData['name'];
$full_path = $imgData['full_path'];
$type = $imgData['type'];
$tmp_name = $imgData['tmp_name'];
$size = $imgData['size'];
$sizeKb = $size/1000;
$sizeZ = floor($sizeKb);//পূর্ণ সংখ্যার জন্য

echo "name = $name<br> full_path = $full_path <br> type = $type <br> size = $sizeZ KB" 

if(!empty($name)){
	$location = "Uploads/up-$name";
	if(move_uploaded_file($tmp_name,$location)){
		echo "upload success!!<br>";
		echo "<img src='$location' height='100px' width='100px'>";
	}else{
		echo "faild";
	}	
}else{
	echo "file not fount";
}
*/
echo "Date of birth : ". date("d-m-Y", strtotime($_REQUEST['d']));
?>
</pre>