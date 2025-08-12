<?php
$con = mysqli_connect("localhost","id20571095_abdur","Abdur7920&&","id20571095_abdur");
if(!$con){
		die("Error ".mysqli_error());
}

$sql = "SELECT * FROM abdur ";
$query = mysqli_query($con, $sql);

$data = array();

foreach($query as $item){
	$user['id'] = $item['id'];
	$user['name'] = $item['name'];
	$user['email'] = $item['email'];
	array_push($data, $user);
}
header('Content-Type: application/json; charset=utf-8');
echo json_encode($data);


	
?>