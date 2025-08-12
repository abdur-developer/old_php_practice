<h1>index.php</h1>
<head><link rel="stylesheet" href="style.css" /></head>
<?php

	$connect = mysqli_connect("localhost","abdur","000000","abduruser");
	if(!$connect){
		die("Error ".mysqli_error());
	}
	
	if(isset( $_REQUEST['result'] )){
		echo $_REQUEST['result'];
	}
	
	$sql = "SELECT * FROM `user-data`";
	
	
	$fatch = mysqli_query($connect, $sql);
	$count = 0;
	$count = mysqli_num_rows($fatch);
	
	if($count > 0){
		?>
		
	<table class="tablestyle">
		<thead style="background-color:green">
		<tr>
			<th>ID</th>
			<th>NAME</th>
			<th>EMAIL</th>
			<th>PASSWORD</th>
			<th>ACTION</th>
		</tr>
		</thead>
		
		<?php
		
		while($row = mysqli_fetch_assoc($fatch)){
		?>

		<tbody style="background-color:gray">
		<tr>
			<td><?php echo $row['id']; ?></td>
			<td><?php echo $row['username']; ?></td>
			<td><?php echo $row['email']; ?></td>
			<td><?php echo $row['password']; ?></td>
			<td><a href="update_data.php?id=<?php echo $row['id']; ?>">Edit</a>
			|| <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a></td>
		</tr>
	</tbody>
		
		<?php
		
		}
		?></table><?php
	}else{
		echo "data not found";
	}









?>