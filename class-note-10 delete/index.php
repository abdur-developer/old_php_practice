<h1>index.php</h1>
<head><link rel="stylesheet" href="style.css" /></head>
<?php

	$connect = mysqli_connect("localhost","abdur","000000","abduruser");
	if(!$connect){
		die("Error ".mysqli_error());
	}
	
	/*if(isset( $_REQUEST['result'] )){
		echo $_REQUEST['result'];
	}*/
	if(isset($_REQUEST['check'])){
		$check_data = $_REQUEST['check'];
		$marked = implode(",", $check_data);
		//var_dump($check_data);
		
		$sql = "DELETE FROM `user-data` WHERE id in ($marked)";
		
		mysqli_query($connect, $sql);
	}
	
	
	
	$sql = "SELECT * FROM `user-data`";
	
	
	$fatch = mysqli_query($connect, $sql);
	$count = mysqli_num_rows($fatch);
	
	if($count > 0){
		?>
	<form action="index.php" method="get">	
	<table class="tablestyle">
		<thead style="background-color:green">
		<tr>
			<th style="color:white">ID</th>
			<th style="color:white">NAME</th>
			<th style="color:white">EMAIL</th>
			<th style="color:white">PASSWORD</th>
			<th><input type="submit" value="Delete" name="submit"></th>
		</tr>
		</thead>
		<tbody>
		<?php
		
		while($row = mysqli_fetch_assoc($fatch)){
		?>

		
		<tr>
			<td><?php echo $row['id']; ?></td>
			<td><?php echo $row['username']; ?></td>
			<td><?php echo $row['email']; ?></td>
			<td><?php echo $row['password']; ?></td>
			<td><input type="checkbox" name="check[]" value="<?php echo $row['id']; ?>"></td>
		</tr>
	
		
		<?php
		
		}
		?></tbody></table></form><?php
	}else{
		echo "data not found";
	}









?>