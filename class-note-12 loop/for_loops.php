<?php
echo "normal loop<br>----------------------------------------------------------------------------<br>";
for($i = 0; $i < 10; $i++){
	echo $i." , ";
}
echo "10 <br><br>";
//===========================================
//===========================================
echo "nestet loop<br>----------------------------------------------------------------------------<br>";
for($i = 1; $i <= 3; $i++){
	echo "outer loop $i<br>";
	for($j = 1; $j <= $i ; $j++){
		echo "____inner loop $j<br>";
	}
}
echo "<br>";
//===========================================
//===========================================
echo "neumwric array<br>----------------------------------------------------------------------------<br>";
$rool = array(1, 2, 3, 4, 5);
for($i = 0; $i < count($rool); $i++){
echo $rool[$i]." ,";
}
echo "6 <br><br>";
//===========================================
//===========================================
echo "assosiative array<br>----------------------------------------------------------------------------<br>";
$rool = array("abdur" => 10, "rahman" => 20, "hamid" => 30);
$keys = array_keys($rool);
for($i = 0; $i < count($keys); $i++){
echo $keys[$i]." => ".$rool[$keys[$i]]." ,";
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
for($i=0; $i< count($malti); $i++){
	for($j=0; $j < count($malti[$i]); $j++){
		echo $malti[$i][$j]." ,";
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

for($i=0; $i < count($keys); $i++){
$malti_keys = array_keys($malti[ $keys[$i] ]);
	
	for($j=0; $j < count($malti_keys); $j++){
		echo $keys[$i].", ".$malti_keys[$j]." = ".$malti[ $keys[$i] ][$malti_keys[$j]]." ,";
	}
	echo "<br>";
}echo "<br>";
?>