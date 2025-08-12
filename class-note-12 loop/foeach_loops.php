<?php
echo "neumwric array<br>----------------------------------------------------------------------------<br>";
$rool = array(1, 2, 3, 4, 5);
foreach($rool as $value){
echo $value." ,";
}
echo "6 <br><br>";
//===========================================
//===========================================
echo "assosiative array<br>----------------------------------------------------------------------------<br>";
$rool = array("abdur" => 10, "rahman" => 20, "hamid" => 30);
$keys = array_keys($rool);
foreach($keys as $value){
echo $value." => ".$rool[$value]." ,";
}
echo "<br><br>";
//===========================================
//===========================================
echo "maltidimantional neumaric array<br>----------------------------------------------------------------------------<br>";
$malti = array(
		array(1, 2, 3),
		array(10, 20, 30),
		array(100, 200, 300)
		);
foreach($malti as $value){
	foreach($value as $data){
		echo $data." ,";
	}
	echo "<br>";
}
//===========================================
//===========================================
echo "maltidimantional assosiative array<br>----------------------------------------------------------------------------<br>";
$malti = array(
		"rahul" => array("abdur" => 1, "rahman" => 2, "hamid" => 3),
		"sumit" => array("softwer" => 10, "app" => 20, "aysha" => 30),
		"lion" => array("engeener" => 100, "developer" => 200, "khadija" => 300)
		);
$keys = array_keys($malti);

foreach($keys as $value){
$malti_keys = array_keys($malti[$value]);
	
	foreach($malti_keys as $data){
		echo $value.", ".$data." = ".$malti[$value][$data]." ,";
	}
	echo "<br>";
}echo "<br>";
?>