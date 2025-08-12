<?php
$i = 0;
echo "normal loop<br>----------------------------------------------------------------------------<br>";
while($i < 10){
	echo $i." , ";
	$i++;
}
echo "10 <br><br>";
//===========================================
//===========================================
echo "nestet loop<br>----------------------------------------------------------------------------<br>";
$i = 0;
while( $i < 3){
	echo "outer loop $i<br>";
	
	$j = 0;
	while( $j <= $i){
		echo "____inner loop $j<br>";
		$j++;
	}
	$i++;
}
echo "<br>";
//===========================================
//===========================================
echo "neumwric array<br>----------------------------------------------------------------------------<br>";
$i = 0;
$rool = array(1, 2, 3, 4, 5);
while( $i < count($rool)){
echo $rool[$i]." ,";
$i++;
}
echo "6 <br><br>";
//===========================================
//===========================================
echo "assosiative array<br>----------------------------------------------------------------------------<br>";
$i = 0;
$rool = array("abdur" => 10, "rahman" => 20, "hamid" => 30);
$keys = array_keys($rool);
while($i < count($keys)){
echo $keys[$i]." => ".$rool[$keys[$i]]." ,";
$i++;
}
echo "<br><br>";
//===========================================
//===========================================
echo "maltidimantional neumaric array<br>----------------------------------------------------------------------------<br>";
$i = 0;
$j = 0;
$malti = array(
		array(1, 2, 3),
		array(10, 20, 30),
		array(100, 200, 300)
		);
while($i< count($malti)){
	$j = 0;
	while($j < count($malti[$i])){
		echo $malti[$i][$j]." ,";
		$j++;
	}
	$i++;
	echo "<br>";
}
//===========================================
//===========================================
echo "maltidimantional assosiative array<br>----------------------------------------------------------------------------<br>";
$i = 0;
$j = 0;
$malti = array(
		"rahul" => array("abdur" => 1, "rahman" => 2, "hamid" => 3),
		"sumit" => array("softwer" => 10, "app" => 20, "aysha" => 30),
		"lion" => array("engeener" => 100, "developer" => 200, "khadija" => 300)
		);
$keys = array_keys($malti);

while($i < count($keys)){
$malti_keys = array_keys($malti[ $keys[$i] ]);
	
	$j = 0;
	while($j < count($malti_keys)){
		echo $keys[$i].", ".$malti_keys[$j]." = ".$malti[ $keys[$i] ][$malti_keys[$j]]." ,";
		$j++;
	}
	$i++;
	echo "<br>";
}echo "<br>";
?>