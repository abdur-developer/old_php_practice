<h1>All users</h1>

<form action="insert.php" method="post" enctype="multipart/form-data">
<input type="text" name="username" placeholder="username">
<input type="email" name="email" placeholder="email">
<input type="password" name="password" placeholder="password">
<input type="file" name="file">
<input type="submit" name="submit" value="submit">
</form>

<?php

	
$connect = mysqli_connect("localhost","abdur","000000","abduruser");
if(!$connect){
	die("Error ".mysqli_error());
}

if(isset($_REQUEST['result'])){
	$text = $_REQUEST['result'];
	echo "<font color='green'>$text</font>";
}

$sql = "SELECT * FROM `user-data`";

$query = mysqli_query($connect, $sql);
$count = 0;
$count = mysqli_num_rows($query);

if($count > 0){

	?>
		
		<table align="center">
		<caption>User List</caption>
		<thead>
		<tr style="background-color: yellow">
			<th> serial </th>
			<th> Id </th>
			<th> username </th>
			<th> profile_img </th>
			<th> email </th>
			<th> password </th>
			<th> action </th>
		</tr>
		</thead>
		<?php
		$serial = 1;
		while($row = mysqli_fetch_assoc($query)){
		?>
		<tr style="background-color: white">
			<td> <?php echo $serial; ?> </td>
			<td> <?php echo $row['id']; ?> </td>
			
			<td> <?php echo $row['username']; ?> </td>
			
			<td align="center"> <img src="<?php echo 'Uploads/'.$row['profile_img']; ?>" width="50px" height="50px"> </td>
			
			<td> <?php echo $row['email']; ?> </td>
			
			<td> <?php echo $row['password']; ?> </td>
			
			<td> <a href="update.php?id= <?php echo $row['id']; ?>">Edit</a> || <a onclick="return confirm('are you sure for delete.?')" href="delete.php?id=<?php echo $row['id']; ?>&img_url=<?php echo $row['profile_img']; ?>">delete</a> </td>
		</tr>
		
		
		<?php
	}
	$serial++;
}

?>
		</table>