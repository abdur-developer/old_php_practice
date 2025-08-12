<h1>update_data.php</h1>

<?php

if(isset($_REQUEST['id'])){

	$id = $_REQUEST['id'];
	
	$connect = mysqli_connect("localhost","abdur","000000","abduruser");
	if(!$connect){
		die("Error ".mysqli_error());
	}
	
	
	$sql = "SELECT * FROM `user-data` WHERE id = $id";
	$fatch = mysqli_query($connect, $sql);
	
	if($row = mysqli_fetch_assoc($fatch)){
		$username = $row['username'];
		$email = $row['email'];
		$password = $row['password'];
		
		?>
		
<form action="update_data_query.php" method="get">

	<input type="text" value="<?php echo $username ;?>" name="username"><br><br>

	<input type="email" value="<?php echo $email ;?>" name="email"><br><br>

	<input type="password" value="<?php echo $password ;?>" name="password"><br><br>

	<input type="submit" value="Update Data" name="submit"><br><br>

	<input type="hidden" value="<?php echo $id ;?>" name="hidden">
</form>
		
		<?php
		
		
	}
	
	
	
	
	
	
	
	
	
	
	
	
	
	
}
?>