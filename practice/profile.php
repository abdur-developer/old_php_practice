<h1>profile.php</h1>

<?php
if(isset($_REQUEST['img'])){
	$img = $_REQUEST['img'];
	
	echo "<img src='Uploads/$img' height='100px' width='100px'>";
}

?>
