<h1>index.php</h1>

<?php

	
	$connect = mysqli_connect("localhost","abdur","000000","abduruser");
	if(!$connect){
		die("Error ".mysqli_error());
	}
	
	$sql = "SELECT * FROM `user-data`";
	
	$count = 0;
	$fatch = mysqli_query($connect, $sql);
	$count = mysqli_num_rows($fatch);
	
	if($count > 0){
		/*
		এগুলাও ব্যাবহার করা যাবে......
		mysqli_fetch_row($fatch),
		mysqli_fetch_assoc($fatch)
		*/
		while($row = mysqli_fetch_array($fatch)){
			
			//echo "{$row['password']}"."<br>";
			echo "<pre>";
			print_r($row);
			echo "</pre>";
		}
	}else{
		echo "data not found";
	}




?>