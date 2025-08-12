<?php
$i = 0;
echo "normal loop<br>----------------------------------------------------------------------------<br>";
do{
	echo $i." , ";
	$i++;
}while($i < 10);
echo "10 <br><br>";
//===========================================
//===========================================
echo "nestet loop<br>----------------------------------------------------------------------------<br>";
$i = 0;
do{
	echo "outer loop $i<br>";
	
	$j = 0;
	do{
		echo "____inner loop $j<br>";
		$j++;
	}while( $j <= $i);
	$i++;
}while( $i < 3);
echo "<br>";
//===========================================
//===========================================
echo "neumwric array<br>----------------------------------------------------------------------------<br>";
$i = 0;
$rool = array(1, 2, 3, 4, 5);
do{
echo $rool[$i]." ,";
$i++;
}while( $i < count($rool));
echo "6 <br><br>";
//===========================================
//===========================================
echo "assosiative array<br>----------------------------------------------------------------------------<br>";
$i = 0;
$rool = array("abdur" => 10, "rahman" => 20, "hamid" => 30);
$keys = array_keys($rool);
do{
echo $keys[$i]." => ".$rool[$keys[$i]]." ,";
$i++;
}while($i < count($keys));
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
do{
	$j = 0;
	do{
		echo $malti[$i][$j]." ,";
		$j++;
	}while($j < count($malti[$i]));
	$i++;
	echo "<br>";
}while($i< count($malti));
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

do{
$malti_keys = array_keys($malti[ $keys[$i] ]);
	
	$j = 0;
	do{
		echo $keys[$i].", ".$malti_keys[$j]." = ".$malti[ $keys[$i] ][$malti_keys[$j]]." ,";
		$j++;
	}while($j < count($malti_keys));
	$i++;
	echo "<br>";
}while($i < count($keys));
echo "<br>";
?>