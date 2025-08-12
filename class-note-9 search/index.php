<h1>Index.php</p>

<form action="index.php" method="post">
<input type="text" placeholder="by username" name="text">
<input type="submit" value="search" name="btn">
</form>

<?php
$dbconnect = mysqli_connect("localhost","abdur","000000","abduruser");
if(!$dbconnect){
		die("Error ".mysqli_error());
}
if(isset($_REQUEST['btn'])){
	$rcv = $_REQUEST['text'];
	$sql = "SELECT * FROM `user-data` WHERE username LIKE '%$rcv%'";
	$fatch = mysqli_query($dbconnect, $sql);
	?>
	<table>
		<thead>
			<tr>
			<td>ID</td>
			<td>username</td>
			<td>email</td>
			<td>image</td>
			</tr>
		</thead>
	<?php
	if($row = mysqli_fetch_assoc($fatch)){
		$id = $row['id'];
		$username = $row['username'];
		$email = $row['email'];
		$img_url = $row['profile_img'];
		?>
		<tbody>
			<tr>
			<td><?php echo $id; ?></td>
			<td><?php echo $username; ?></td>
			<td><?php echo $email; ?></td>
			<td><img src="<?php echo "Uploads/".$img_url; ?>" width="50px"></td>
			</tr>
		</tbody>
		<?php
	}
}else{
	echo "notset";
}

?>
	</table>