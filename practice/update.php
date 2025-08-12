<h1>update.php</h1>

<?php
if(isset($_REQUEST['id'])){
	$id = $_REQUEST['id'];
	
	$connect = mysqli_connect("localhost","abdur","000000","abduruser");
	if(!$connect){
	die("Error ".mysqli_error());
	}
	
	$sql = "SELECT * FROM `user-data` WHERE id = $id";
	$query = mysqli_query($connect, $sql);
	

	if($row = mysqli_fetch_assoc($query)){
		$username = $row['username'];
		$email = $row['email'];
		$password = $row['password'];
		
		?>
		<form action="update_data.php" method="post">
		
		<table>
		<tr>
		<td>Username</td>
		<td><input type="text" name="username" value="<?php echo $username;?>"></td>
		</tr>
		<tr>
		<td>Email</td>
		<td><input type="email" name="email" value="<?php echo $email;?>"></td>
		</tr>
		<tr>
		<td>Password</td>
		<td><input type="password" name="password" value="<?php echo $password;?>"></td>
		</tr>
		<tr>
		<td></td>
		<td><input type="submit" name="submit" value="Update Data"></td>
		</tr>
		</table>
		<input type="hidden" name="id" value="<?php echo $id;?>">
		
		</form>
		<?php
	}
	
	
	
	
	
	
	
	
	
	
}

?>
